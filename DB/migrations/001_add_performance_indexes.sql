-- Non-destructive performance indexes for our_queue (MySQL 8.4.13)
-- Safe to run once; adds composite indexes for hot queue/report/auth queries.

ALTER TABLE `queues`
  ADD INDEX `idx_queues_date_service_called_status` (`date_created`, `service_id`, `called`, `status`),
  ADD INDEX `idx_queues_date_window_called` (`date_created`, `window_id`, `called`);

ALTER TABLE `user_token`
  ADD INDEX `idx_user_token_session_id` (`session_id`);

ALTER TABLE `queue_details`
  ADD INDEX `idx_qd_names` (`olname`, `ofname`),
  ADD INDEX `idx_qd_trans_code` (`trans_code`);
