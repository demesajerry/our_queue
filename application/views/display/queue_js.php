<script>
window.onload = function() {
  // Get the reference to the message_box
  var priorityDiv = document.getElementById("priority_box");
  if (!priorityDiv) return;

  // Function to adjust font size dynamically
  function adjustFontSize() {
      // Get the width and height of the message_box
      var width = priorityDiv.offsetWidth;
      var height = priorityDiv.offsetHeight;

      // Get the text content
      var text = priorityDiv.innerText;

      // Create a temporary span element to measure text dimensions
      var span = document.createElement("span");
      span.style.fontSize = "1vw"; // Initial font size for calculation
      span.style.visibility = "hidden"; // Make the span element invisible
      span.textContent = text;

      // Append the span to the body to calculate its dimensions
      document.body.appendChild(span);

      // Calculate the optimal font size to fit within the div
      var fontSize = Math.min(width / span.offsetWidth, height / span.offsetHeight) * parseFloat(window.getComputedStyle(span).fontSize);

      // Remove the temporary span element
      document.body.removeChild(span);

      // Apply the calculated font size
      priorityDiv.style.fontSize = fontSize + "px";
  }

  // Call the adjustFontSize function initially and on window resize
  adjustFontSize();
  window.addEventListener("resize", adjustFontSize);
}

var cachedVoices = [];
var currentUtterance = null;
var announcementQueue = [];
var isAnnouncing = false;

function loadSpeechVoices() {
  if (!('speechSynthesis' in window)) return [];
  var voices = window.speechSynthesis.getVoices() || [];
  if (voices.length > 0) {
    cachedVoices = voices;
  }
  return cachedVoices;
}

if ('speechSynthesis' in window) {
  loadSpeechVoices();
  if (typeof window.speechSynthesis.onvoiceschanged !== 'undefined') {
    window.speechSynthesis.onvoiceschanged = loadSpeechVoices;
  }
}

function selectVoice(preferOnline) {
  var voices = loadSpeechVoices();
  if (!voices || voices.length === 0) {
    return null;
  }
  var desiredVoice = null;
  if (preferOnline) {
    desiredVoice =
      voices.find(function(v) { return v.lang === 'en-US' && v.name === 'Google US English'; }) ||
      voices.find(function(v) { return v.lang === 'en-US' && v.name === 'Microsoft Zira - English (United States)'; }) ||
      voices.find(function(v) { return v.lang === 'en-US'; }) ||
      voices.find(function(v) { return v.lang && v.lang.indexOf('en') === 0; }) ||
      voices.find(function(v) { return v.default; }) ||
      voices[0];
  } else {
    desiredVoice =
      voices.find(function(v) { return v.lang === 'en-US' && v.name === 'Microsoft Zira - English (United States)'; }) ||
      voices.find(function(v) { return v.lang === 'en-US' && v.localService; }) ||
      voices.find(function(v) { return v.lang === 'en-US'; }) ||
      voices.find(function(v) { return v.lang && v.lang.indexOf('en') === 0; }) ||
      voices.find(function(v) { return v.default; }) ||
      voices[0];
  }
  return desiredVoice || null;
}

function speakUtterance(toSpeak, preferOnline, onDone) {
  if (!('speechSynthesis' in window) || typeof SpeechSynthesisUtterance === 'undefined') {
    if (typeof onDone === 'function') onDone();
    return;
  }
  var finished = false;
  var safetyTimer = null;
  function finish() {
    if (finished) return;
    finished = true;
    if (safetyTimer) {
      clearTimeout(safetyTimer);
      safetyTimer = null;
    }
    currentUtterance = null;
    if (typeof onDone === 'function') onDone();
  }

  var text = `${toSpeak}`;
  var msg = new SpeechSynthesisUtterance(text);
  var voice = selectVoice(preferOnline);
  if (voice) {
    msg.voice = voice;
    msg.lang = voice.lang || 'en-US';
  } else {
    msg.lang = 'en-US';
  }
  msg.rate = 9 / 10;
  msg.pitch = 1;
  msg.onend = finish;
  msg.onerror = finish;
  currentUtterance = msg;

  // Guard against Chrome's silent-stuck speechSynthesis queue bug
  try {
    if (window.speechSynthesis.paused) {
      window.speechSynthesis.resume();
    }
  } catch (err) {}

  safetyTimer = setTimeout(function() {
    try {
      window.speechSynthesis.cancel();
    } catch (err) {}
    finish();
  }, 15000);

  try {
    window.speechSynthesis.speak(msg);
  } catch (err) {
    finish();
  }
}

function speak_local(toSpeak, onDone) {
  speakUtterance(toSpeak, false, onDone);
}

function speak(toSpeak, onDone) {
  speakUtterance(toSpeak, true, onDone);
}

$(document).ready(function() {
  $("#user_interaction_modal").modal("show");
   $('#carouselExampleControls').carousel({ pause: "false"});
   // Function to compute required screen size and set zoom level
  function fitWebpageWithinViewport() {
    var contentWidth = $(document).width();
    var contentHeight = $(document).height();
    var viewportWidth = $(window).width();
    var viewportHeight = $(window).height();
    
    // Calculate required zoom levels for width and height
    var zoomWidth = viewportWidth / contentWidth;
    var zoomHeight = viewportHeight / contentHeight;
    
    // Use the smaller of the two zoom levels to fit entire content within viewport
    var zoomLevel = Math.min(zoomWidth, zoomHeight);
    
    // Set the zoom level
    $('body').css('zoom', zoomLevel);
  }
  
  // Call the function to fit the webpage within viewport
  // fitWebpageWithinViewport();

  $('#carouselExampleControls').on('slid.bs.carousel', function() {
    var activeItem = document.querySelector('.carousel-item.active'); // Get active div
    if (!activeItem) return;
    var video = activeItem.querySelector('video'); // Check if active div content is video
    if (video == null) {
      // If not video, transition after 15 seconds
      setTimeout(function() {
        $('#carouselExampleControls').carousel('next'); // Go to next slide
      }, 15000); // 15 seconds delay
    } else {
      // If video
      video.play();
      video.onplay = function() {
        video.currentTime = 0; // On show of video, reset video to start
      }
      video.onended = function() {
        $('#carouselExampleControls').carousel('next'); // On end of video, go to next slide
      };
    }
  });

  // Check if the first slide is a video, if so, start it and listen for its end
  var firstItem = document.querySelector('.carousel-item:first-child');
  var firstVideo = firstItem ? firstItem.querySelector('video') : null;
  if (firstVideo) {
    firstVideo.play();
    firstVideo.onplay = function() {
      firstVideo.currentTime = 0; // On show of video, reset video to start
    }
    firstVideo.onended = function() {
      $('#carouselExampleControls').carousel('next'); // On end of video, go to next slide
    };
  }else{
    setTimeout(function() {
      $('#carouselExampleControls').carousel('next'); // Go to next slide
    }, 15000); // 15 seconds delay
  } 
  var sound = document.createElement("audio");
  sound.preload = "auto";
  sound.muted = false;
  sound.src = "<?php echo base_url(); ?>assets/sounds/paging.mp3";
  window.sound = sound;
  var displayAudioUnlocked = false;

  function removeUnlockListeners() {
    document.removeEventListener('click', unlockDisplayAudioAndSpeech, true);
    document.removeEventListener('keydown', unlockDisplayAudioAndSpeech, true);
    document.removeEventListener('touchstart', unlockDisplayAudioAndSpeech, true);
  }

  function unlockDisplayAudioAndSpeech() {
    if (displayAudioUnlocked) return;
    displayAudioUnlocked = true;
    try {
      sound.muted = true;
      var p = sound.play();
      if (p && typeof p.then === 'function') {
        p.then(function () {
          sound.pause();
          sound.currentTime = 0;
          sound.muted = false;
          removeUnlockListeners();
        }).catch(function () {
          sound.muted = false;
          displayAudioUnlocked = false;
        });
      } else {
        sound.pause();
        sound.currentTime = 0;
        sound.muted = false;
        removeUnlockListeners();
      }
    } catch (err) {
      sound.muted = false;
      displayAudioUnlocked = false;
    }

    if ('speechSynthesis' in window && typeof SpeechSynthesisUtterance !== 'undefined') {
      try {
        loadSpeechVoices();
        if (!isAnnouncing) {
          window.speechSynthesis.cancel();
          window.speechSynthesis.resume();
          var primer = new SpeechSynthesisUtterance('');
          primer.volume = 0;
          window.speechSynthesis.speak(primer);
        } else if (window.speechSynthesis.paused) {
          window.speechSynthesis.resume();
        }
      } catch (err) {}
    }
  }

  document.addEventListener('click', unlockDisplayAudioAndSpeech, { capture: true });
  document.addEventListener('keydown', unlockDisplayAudioAndSpeech, { capture: true });
  document.addEventListener('touchstart', unlockDisplayAudioAndSpeech, { capture: true });

  function processAnnouncementQueue() {
    if (isAnnouncing || announcementQueue.length === 0) return;
    isAnnouncing = true;
    var item = announcementQueue.shift();

    function triggerSpeech() {
      setTimeout(function() {
        //volume 25% of the playing video before calling client number
        const video = document.getElementById('videoPlayer');
        if (video) {
          video.volume = 0.25; // Set volume to 25%
        }
        // Reset any stuck Chrome speech queue before starting this announcement
        if ('speechSynthesis' in window) {
          try {
            if (window.speechSynthesis.speaking || window.speechSynthesis.pending) {
              window.speechSynthesis.cancel();
            }
            if (window.speechSynthesis.paused) {
              window.speechSynthesis.resume();
            }
          } catch (err) {}
        }
        var speakFn = item.isOnline ? speak : speak_local;
        // Small 50ms tick after cancel() avoids Chrome dropping the next utterance
        setTimeout(function() {
          speakFn(item.text, function() {
            speakFn(item.text, function() {
              isAnnouncing = false;
              processAnnouncementQueue();
            });
          });
        }, 50);
      }, 3000);
    }

    try {
      sound.muted = false;
      sound.currentTime = 0;
      var p = sound.play();
      if (p && typeof p.then === 'function') {
        p.then(triggerSpeech).catch(triggerSpeech);
      } else {
        triggerSpeech();
      }
    } catch (err) {
      sound.muted = false;
      triggerSpeech();
    }
  }

  function handleCalledTicket(val) {
    if (!val) return;
    var cleanTicket = String(val.ticket_number || '').trim();
    if (!cleanTicket || cleanTicket === '0') return;
    var ticket_number = cleanTicket.split('').join(' ');
    var ticket_number_speak = ticket_number.replace(/0/g, "Zero"); //replace all 0 to ZERO
    var WordsToSpeak = `Client number ${ticket_number_speak} Please Proceed to window number ${val.window}`;
    var isOnline = (typeof val.is_online === 'boolean') ? val.is_online : (navigator.onLine !== false);
    announcementQueue.push({
      text: WordsToSpeak,
      isOnline: isOnline
    });
    processAnnouncementQueue();
    var ticket_no = cleanTicket.includes('P') ? `<span class="text-danger">${cleanTicket}</span>` : cleanTicket;
    $('.serving' + val.window_id).html(`${ticket_no}`).effect("highlight", {color: '#fff'}, 3000);
    $('.serving' + val.window_id).effect("pulsate", 4000).promise().done(function() {
      $('.ticket_number_display').removeClass('glow');
    });
  }

  window.testDisplayCall = function(ticketNumber, windowId, windowLabel) {
    handleCalledTicket({
      window_id: windowId || 1,
      window: windowLabel || String(windowId || 1),
      ticket_number: String(ticketNumber || '1001'),
      is_online: navigator.onLine !== false
    });
  };

  // Lightweight non-overlapping JSON polling (replaces infinite SSE which is buffered by Apache mod_fcgid)
  var lastWindowTickets = {};
  var isFirstDisplayPoll = true;
  var displayPollTimer = null;
  var isDisplayPollingStopped = false;

  function pollServingNow() {
    if (isDisplayPollingStopped) return;
    $.ajax({
      type: "GET",
      url: "<?php echo site_url('Display/poll_serving_now'); ?>",
      dataType: "JSON",
      cache: false,
      timeout: 10000,
      global: false,
      suppressOurToast: true,
      success: function(res) {
        if (!res || !Array.isArray(res.windows)) return;
        $.each(res.windows, function(_idx, item) {
          var key = String(item.window_id);
          var rawVal = (item.raw_ticket !== undefined && item.raw_ticket !== null)
            ? String(item.raw_ticket)
            : String(item.ticket_number || '');
          if (isFirstDisplayPoll || !(key in lastWindowTickets)) {
            lastWindowTickets[key] = rawVal;
          } else if (lastWindowTickets[key] !== rawVal) {
            lastWindowTickets[key] = rawVal;
            handleCalledTicket(item);
          }
        });
        isFirstDisplayPoll = false;
      },
      complete: function() {
        if (isDisplayPollingStopped) return;
        if (displayPollTimer) {
          clearTimeout(displayPollTimer);
        }
        displayPollTimer = setTimeout(pollServingNow, 1500);
      }
    });
  }

  pollServingNow();

  $(window).on('beforeunload', function() {
    isDisplayPollingStopped = true;
    if (displayPollTimer) {
      clearTimeout(displayPollTimer);
      displayPollTimer = null;
    }
  });



  var intervalCount = 5; // Number of times to glow and unglow
  var intervalDuration = 1000; // Duration of each interval in milliseconds

  function toggleGlow() {
    $('.ticket_number_display').toggleClass('glow'); // Add or remove the glow class
    intervalCount--;

    if (intervalCount > 0) {
      setTimeout(toggleGlow, intervalDuration); // Call toggleGlow again after intervalDuration
    }
  }

  $.ajax({
    type: "GET",
    url: baseurl+'Display/get_last_queue',
    dataType: "json",
    success: function(data) {
        // Check if response contains messages
        if (data) {
          $.each(data,function(key,val){
            var ticket_no = val.ticket_number.includes('P')?`<span class="text-danger">${val.ticket_number}</span>`:val.ticket_number;
            $('.serving'+val.window_id).html(`${ticket_no}`).effect("highlight", {color: '#fff'}, 3000);
            $('.serving'+val.window_id).effect("pulsate",4000).promise().done(function() {
              $('.ticket_number_display').removeClass('glow');
            });
          })
        }
    }
  });


  $.ajax({
    type: "GET",
    url: baseurl+'Display/get_messages',
    dataType: "json",
    success: function(data) {
        // Check if response contains messages
        if (data) {
          var messages = `<marquee>`;
          $.each(data,function(key,val){
             messages += `${val.display_messages} | `;
          })
          messages += `</marquee>`;
          $("#message_box").html(`${messages}`);
        }
    },
    error: function(xhr, status, error) {
        console.error("Error fetching messages:", error);
        $("#message-box").text("Error fetching messages.");
    }
  });
});
</script>
<!--   <script src="https://code.responsivevoice.org/responsivevoice.js"></script> -->