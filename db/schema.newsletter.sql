-- Newsletter subscriber list
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id                 INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  email              VARCHAR(254)     NOT NULL,
  email_normalized   VARCHAR(254)     NOT NULL,
  status             ENUM('pending','active','unsubscribed','bounced') NOT NULL DEFAULT 'pending',
  langs              VARCHAR(16)      NOT NULL DEFAULT 'es',  -- CSV: "es", "es,de", "es,de,zh"
  confirm_token      CHAR(64)         NULL,
  confirm_expires_at DATETIME         NULL,
  confirmed_at       DATETIME         NULL,
  unsubscribe_token  CHAR(64)         NOT NULL,
  unsubscribed_at    DATETIME         NULL,
  source             VARCHAR(32)      NULL,     -- 'footer', 'page', 'manual'
  ip_signup          VARCHAR(45)      NULL,     -- prueba de consentimiento GDPR
  ua_signup          VARCHAR(255)     NULL,
  created_at         DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_email_norm (email_normalized),
  UNIQUE KEY uq_unsub (unsubscribe_token),
  KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One row per newsletter send (one per post)
CREATE TABLE IF NOT EXISTS newsletter_campaigns (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  post_id          INT UNSIGNED NOT NULL,
  created_by       INT UNSIGNED NOT NULL,  -- admin_users.id
  status           ENUM('draft','enqueued','sending','done','cancelled') NOT NULL DEFAULT 'draft',
  subject_snapshot VARCHAR(255) NULL,      -- título capturado al enqueue
  total_queued     INT UNSIGNED NOT NULL DEFAULT 0,
  total_sent       INT UNSIGNED NOT NULL DEFAULT 0,
  total_failed     INT UNSIGNED NOT NULL DEFAULT 0,
  created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  enqueued_at      DATETIME     NULL,
  finished_at      DATETIME     NULL,
  PRIMARY KEY (id),
  KEY idx_post   (post_id),
  KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One row per recipient per campaign; drained by cron
CREATE TABLE IF NOT EXISTS newsletter_queue (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  campaign_id   INT UNSIGNED    NOT NULL,
  subscriber_id INT UNSIGNED    NOT NULL,
  lang          CHAR(2)         NOT NULL,
  status        ENUM('pending','sending','sent','failed','skipped') NOT NULL DEFAULT 'pending',
  attempts      TINYINT UNSIGNED NOT NULL DEFAULT 0,
  last_error    VARCHAR(500)    NULL,
  scheduled_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  locked_at     DATETIME        NULL,
  locked_by     VARCHAR(64)     NULL,  -- run ID para detectar ejecuciones solapadas
  sent_at       DATETIME        NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_campaign_sub (campaign_id, subscriber_id),  -- idempotencia al re-enqueue
  KEY idx_drain  (status, scheduled_at),
  KEY idx_campaign (campaign_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Log permanente de envíos exitosos
CREATE TABLE IF NOT EXISTS newsletter_sends (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  campaign_id     INT UNSIGNED    NOT NULL,
  subscriber_id   INT UNSIGNED    NOT NULL,
  lang            CHAR(2)         NOT NULL,
  sent_at         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  smtp_message_id VARCHAR(255)    NULL,  -- Message-ID del servidor SMTP (debug)
  PRIMARY KEY (id),
  KEY idx_campaign (campaign_id),
  KEY idx_sub      (subscriber_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Rate-limit de intentos de registro por IP (mismo patrón que login_attempts)
CREATE TABLE IF NOT EXISTS newsletter_signup_attempts (
  ip       VARCHAR(45)  NOT NULL,
  attempts INT UNSIGNED NOT NULL DEFAULT 0,
  last_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (ip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
