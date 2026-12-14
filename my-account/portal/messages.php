<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$gcaConnectCandidates = [
    __DIR__ . '/connect.php',
    __DIR__ . '/../connect.php',
    __DIR__ . '/account/connect.php',
];
foreach ($gcaConnectCandidates as $gcaConnectPath) {
    if (file_exists($gcaConnectPath)) {
        require_once($gcaConnectPath);
        break;
    }
}

$activeClientUsername = trim((string)(
    $username
    ?? $_SESSION['account_user']
    ?? $_SESSION['username']
    ?? $_SESSION['user']
    ?? ''
));
$activeClientAccountId = trim((string)($_SESSION['account_id'] ?? ''));
$isClientLoggedIn = ($activeClientUsername !== '' || $activeClientAccountId !== '');

$unreadAdminMsgs = 0;
if ($isClientLoggedIn && isset($conn) && $conn instanceof mysqli) {
    if ($activeClientUsername !== '' && $activeClientAccountId !== '') {
        $badgeStmt = $conn->prepare(
            "SELECT COUNT(*) AS cnt FROM client_messages WHERE (username = ? OR account_id = ?) AND sender_role = 'admin' AND is_read = 0"
        );
        if ($badgeStmt) {
            $badgeStmt->bind_param("ss", $activeClientUsername, $activeClientAccountId);
            $badgeStmt->execute();
            $badgeRes = $badgeStmt->get_result();
            if ($badgeRow = $badgeRes->fetch_assoc()) {
                $unreadAdminMsgs = (int)($badgeRow['cnt'] ?? 0);
            }
            $badgeStmt->close();
        }
    } elseif ($activeClientUsername !== '') {
        $badgeStmt = $conn->prepare(
            "SELECT COUNT(*) AS cnt FROM client_messages WHERE username = ? AND sender_role = 'admin' AND is_read = 0"
        );
        if ($badgeStmt) {
            $badgeStmt->bind_param("s", $activeClientUsername);
            $badgeStmt->execute();
            $badgeRes = $badgeStmt->get_result();
            if ($badgeRow = $badgeRes->fetch_assoc()) {
                $unreadAdminMsgs = (int)($badgeRow['cnt'] ?? 0);
            }
            $badgeStmt->close();
        }
    } elseif ($activeClientAccountId !== '') {
        $badgeStmt = $conn->prepare(
            "SELECT COUNT(*) AS cnt FROM client_messages WHERE account_id = ? AND sender_role = 'admin' AND is_read = 0"
        );
        if ($badgeStmt) {
            $badgeStmt->bind_param("s", $activeClientAccountId);
            $badgeStmt->execute();
            $badgeRes = $badgeStmt->get_result();
            if ($badgeRow = $badgeRes->fetch_assoc()) {
                $unreadAdminMsgs = (int)($badgeRow['cnt'] ?? 0);
            }
            $badgeStmt->close();
        }
    }
}

$currentScriptDir = basename(dirname((string)($_SERVER['SCRIPT_NAME'] ?? '')));
$messagesHref = ($currentScriptDir === 'account') ? 'messages.php' : 'account/messages.php';
$isMessagesActive = (basename((string)($_SERVER['PHP_SELF'] ?? '')) === 'messages.php');
?>

<style>
    .gca-msg-btn-wrap {
        position: fixed;
        bottom: 30px;
        left: 24px;
        z-index: 99992;
        display: inline-flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        max-width: calc(100vw - 48px);
    }

    .gca-auth-alert-toast {
        display: none;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        border-radius: 14px;
        background: linear-gradient(145deg, rgba(28, 23, 13, 0.98), rgba(11, 11, 10, 0.98));
        border: 1px solid rgba(233, 212, 154, 0.55);
        color: #fffaf0;
        font-size: 12.5px;
        font-weight: 500;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        max-width: min(320px, calc(100vw - 32px));
        animation: gcaAlertFadeIn 0.22s ease;
    }

    .gca-auth-alert-toast.show {
        display: inline-flex;
    }

    .gca-auth-alert-toast i {
        color: #E9D49A;
        font-size: 16px;
        flex-shrink: 0;
    }

    .gca-auth-alert-close {
        background: transparent;
        border: none;
        color: #D6B56D;
        font-size: 16px;
        line-height: 1;
        cursor: pointer;
        padding: 0 2px;
        margin-left: 4px;
    }

    @keyframes gcaAlertFadeIn {
        from {
            opacity: 0;
            transform: translateY(6px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .gca-nav-msg-link {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 18px;
        border-radius: 50px;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 600;
        color: #f8f5ec;
        background: linear-gradient(145deg, rgba(28, 24, 15, 0.95), rgba(12, 12, 11, 0.96));
        border: 1px solid rgba(214, 181, 109, 0.42);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 232, 180, 0.12);
        transition: all 0.25s ease;
        white-space: nowrap;
    }

    .gca-nav-msg-link:hover,
    .gca-nav-msg-link.is-active {
        color: #080808;
        background: linear-gradient(135deg, #E9D49A, #D6B56D, #A8873E);
        border-color: rgba(233, 212, 154, 0.85);
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(214, 181, 109, 0.28);
    }

    .gca-nav-msg-left {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .gca-nav-msg-icon {
        width: 17px;
        height: 17px;
        color: #E9D49A;
        flex-shrink: 0;
        transition: color 0.25s ease;
    }

    .gca-nav-msg-link:hover .gca-nav-msg-icon,
    .gca-nav-msg-link.is-active .gca-nav-msg-icon {
        color: #080808;
    }

    .gca-nav-msg-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 21px;
        height: 21px;
        padding: 0 6px;
        border-radius: 999px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #ffffff;
        border: 1px solid rgba(254, 202, 202, 0.55);
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.45);
    }

    @media(max-width: 640px) {
        .gca-msg-btn-wrap {
            bottom: 76px;
            left: 14px;
            max-width: calc(100vw - 28px);
        }

        .gca-nav-msg-link {
            padding: 10px 15px;
            font-size: 12px;
        }
    }
</style>

<div class="gca-msg-btn-wrap">
    <div id="gcaMessagesAuthAlert" class="gca-auth-alert-toast" role="alert" aria-live="polite">
        <i class="ri-lock-line"></i>
        <span>Log in first to access messages.</span>
        <button type="button" class="gca-auth-alert-close" id="gcaMessagesAlertClose" aria-label="Dismiss alert">&times;</button>
    </div>

    <?php
    // Derive "/globecapital/messages.php" from the current script path so it works
    // even if the app lives in a subfolder other than "/globecapital".
    $gcaScriptPath = (string)($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '');
    $gcaBasePrefix = '';
    if (preg_match('#^(.*/globecapital)(?:/|$)#i', $gcaScriptPath, $gcaMatch)) {
        $gcaBasePrefix = $gcaMatch[1];
    } else {
        $gcaBasePrefix = '/globecapital';
    }
    $messagesHref = rtrim($gcaBasePrefix, '/') . '/messages.php';
    ?>
    <a
        href="<?php echo htmlspecialchars($messagesHref, ENT_QUOTES, 'UTF-8'); ?>"
        id="gcaFloatingMessagesBtn"
        data-logged-in="<?php echo $isClientLoggedIn ? '1' : '0'; ?>"
        class="gca-nav-msg-link<?php echo $isMessagesActive ? ' is-active' : ''; ?>">
        <span class="gca-nav-msg-left">
            <svg class="gca-nav-msg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            <span>Message Admin</span>
        </span>
        <?php if ($isClientLoggedIn && $unreadAdminMsgs > 0): ?>
            <span class="gca-nav-msg-badge" title="<?php echo $unreadAdminMsgs; ?> unread message(s)"><?php echo $unreadAdminMsgs; ?></span>
        <?php endif; ?>
    </a>
</div>

<script>
    (function() {
        const msgBtn = document.getElementById("gcaFloatingMessagesBtn");
        const alertBox = document.getElementById("gcaMessagesAuthAlert");
        const closeBtn = document.getElementById("gcaMessagesAlertClose");
        let alertTimer;

        if (msgBtn && alertBox) {
            msgBtn.addEventListener("click", function(event) {
                const isLoggedIn = msgBtn.getAttribute("data-logged-in") === "1";
                if (!isLoggedIn) {
                    event.preventDefault();
                    alertBox.classList.add("show");
                    clearTimeout(alertTimer);
                    alertTimer = setTimeout(function() {
                        alertBox.classList.remove("show");
                    }, 4500);
                }
            });
        }

        if (closeBtn && alertBox) {
            closeBtn.addEventListener("click", function() {
                alertBox.classList.remove("show");
            });
        }
    })();
</script>