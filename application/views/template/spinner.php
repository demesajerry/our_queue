<!-- Top Indeterminate Progress Bar -->
<div id="our-top-progress" aria-hidden="true">
  <div class="our-top-progress-bar"></div>
</div>

<!-- System-Wide Transparent Pagaraw Orbital Loading Overlay (Ported from OUR-IS) -->
<div id="modal-overlay" role="status" aria-live="polite" aria-label="Loading">
  <div class="our-loader-minimal">
    <div class="our-orbit" aria-hidden="true">
      <span class="our-orbit-halo"></span>
      <span class="our-spinner-ring our-orbit-outer"></span>
      <span class="our-orbit-inner"></span>

      <svg class="our-pagaraw-svg" viewBox="0 0 88 64" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Back wing -->
        <g class="pagaraw-wing-back">
          <polygon points="48,28 42,6 56,20 52,30" fill="#59605c" />
          <polygon points="48,28 56,20 54,29 52,30" fill="#8A1538" opacity="0.75" />
        </g>

        <!-- Pagaraw body & head -->
        <g class="pagaraw-body">
          <path d="M22 36 C15 32, 12 28, 10 29" stroke="#2c302e" stroke-width="2" stroke-linecap="round" />
          <ellipse cx="9" cy="29" rx="3" ry="1.8" transform="rotate(-18 9 29)" fill="#2c302e" />

          <polygon points="27,44 24,58 29,59 32,46" fill="#2c302e" />
          <polygon points="35,45 34,57 39,57 40,46" fill="#3a403d" />

          <path d="M22 36 C24 27, 36 24, 48 27 L56 16 L65 7 L69 11 L60 24 C56 33, 54 43, 44 47 C34 51, 23 46, 22 36 Z"
                fill="#3d4340" />

          <path d="M54 19 C49 15, 44 16, 42 20 C46 19, 50 20, 53 23 Z" fill="#8A1538" />
          <circle cx="61" cy="7" r="2.3" fill="#FFB81C" />

          <polyline points="47,33 57,37 61,49" fill="none" stroke="#434845" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
          <polyline points="51,32 62,34 67,46" fill="none" stroke="#2c302e" stroke-width="3.8" stroke-linecap="round" stroke-linejoin="round" />
        </g>

        <!-- Front clapping wing -->
        <g class="pagaraw-wing-front">
          <polygon points="44,31 14,4 25,25 48,33" fill="#00573F" />
          <polygon points="44,31 25,25 37,30 48,33" fill="#2f3532" opacity="0.85" />
          <line x1="44" y1="31" x2="16" y2="6" stroke="#FFB81C" stroke-width="1.2" stroke-linecap="round" />
        </g>
      </svg>
    </div>
    <p id="our-loader-text" class="our-loader-text">Processing, please wait...</p>
  </div>
</div>

<!-- Hidden legacy anchor kept solely for backward-compatible jQuery selector shim -->
<div id="loader" style="display:none;" aria-hidden="true"></div>
