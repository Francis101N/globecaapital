<!-- GLOBE CAPITAL ASSETS - LIVE ACTIVITY NOTIFICATIONS -->

<style>
    .activity-toast {
        position: fixed;
        z-index: 99999;
        width: min(340px, calc(100vw - 30px));
        padding: 15px;
        border: 1px solid rgba(214, 181, 109, 0.3);
        border-radius: 16px;
        background: rgba(13, 13, 13, 0.96);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        box-shadow: 0 12px 45px rgba(0, 0, 0, 0.45);
        color: #fff;
        opacity: 0;
        pointer-events: none;
        transition: opacity .55s ease, transform .55s ease;
    }

    .activity-toast.show {
        opacity: 1;
        pointer-events: auto;
    }

    /* Four notification positions (clear of fixed bottom bar) */
    .activity-toast.top-left {
        top: 22px;
        left: 22px;
        transform: translateX(-120%);
    }

    .activity-toast.top-left.show {
        transform: translateX(0);
    }

    .activity-toast.top-right {
        top: 22px;
        right: 22px;
        transform: translateX(120%);
    }

    .activity-toast.top-right.show {
        transform: translateX(0);
    }

    .activity-toast.bottom-left {
        bottom: 86px;
        left: 22px;
        transform: translateX(-120%);
    }

    .activity-toast.bottom-left.show {
        transform: translateX(0);
    }

    .activity-toast.bottom-right {
        bottom: 165px;
        right: 22px;
        transform: translateX(120%);
    }

    .activity-toast.bottom-right.show {
        transform: translateX(0);
    }

    .activity-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .activity-avatar {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #E9D49A, #A8873E);
        color: #111;
        font-size: 19px;
    }

    .activity-details {
        flex: 1;
        min-width: 0;
    }

    .activity-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 5px;
    }

    .activity-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #D6B56D;
        text-transform: uppercase;
    }

    .activity-indicator {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #D6B56D;
        box-shadow: 0 0 10px rgba(214, 181, 109, .7);
    }

    .activity-name {
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 4px;
    }

    .activity-description {
        font-size: 11px;
        color: #aaa;
        line-height: 1.5;
    }

    .activity-amount {
        color: #E9D49A;
        font-weight: 700;
    }

    .activity-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        padding-top: 9px;
        border-top: 1px solid rgba(255, 255, 255, .07);
    }

    .activity-location {
        color: #999;
        font-size: 10px;
    }

    .activity-time {
        color: #777;
        font-size: 10px;
    }

    .activity-disclaimer {
        font-size: 9px;
        color: #777;
        margin-top: 8px;
    }

    @media(max-width: 480px) {
        .activity-toast {
            width: calc(100vw - 30px);
        }

        .activity-toast.top-left,
        .activity-toast.top-right {
            top: 85px;
        }

        .activity-toast.bottom-left {
            bottom: 78px;
            left: 15px;
        }

        .activity-toast.bottom-right {
            bottom: 205px;
            right: 15px;
        }

        .activity-toast.top-left {
            left: 15px;
        }

        .activity-toast.top-right {
            right: 15px;
        }
    }

    @media(prefers-reduced-motion: reduce) {
        .activity-toast {
            transition: opacity .2s ease;
        }
    }
</style>

<div id="activityToast" class="activity-toast top-left">
    <div class="activity-content">

        <div class="activity-avatar" id="activityAvatar">
            <i class="ri-user-line"></i>
        </div>

        <div class="activity-details">

            <div class="activity-heading">
                <span class="activity-label" id="activityType">
                    Deposit notification
                </span>
                <span class="activity-indicator"></span>
            </div>

            <div class="activity-name" id="activityName">
                Sample Investor
            </div>

            <div class="activity-description" id="activityDescription">
                Made a deposit of
                <span class="activity-amount">$2,500</span>
            </div>

        </div>

    </div>

    <div class="activity-footer">
        <span class="activity-location" id="activityLocation">
            United States
        </span>
        <span class="activity-time" id="activityTime">
            Sample activity
        </span>
    </div>

    <div class="activity-disclaimer">
        Simulated activity — illustrative examples only.
    </div>
</div>

<script>
    (function() {

        const toast = document.getElementById("activityToast");

        if (!toast) return;

        // Fictional sample data for demonstration only.
        const investors = [{
                name: "James Anderson",
                gender: "male",
                country: "United States",
                flag: "🇺🇸"
            },
            {
                name: "Sophia Williams",
                gender: "female",
                country: "United Kingdom",
                flag: "🇬🇧"
            },
            {
                name: "Daniel Johnson",
                gender: "male",
                country: "Canada",
                flag: "🇨🇦"
            },
            {
                name: "Olivia Martinez",
                gender: "female",
                country: "Spain",
                flag: "🇪🇸"
            },
            {
                name: "Michael Brown",
                gender: "male",
                country: "Australia",
                flag: "🇦🇺"
            },
            {
                name: "Amelia Taylor",
                gender: "female",
                country: "Germany",
                flag: "🇩🇪"
            },
            {
                name: "David Wilson",
                gender: "male",
                country: "Switzerland",
                flag: "🇨🇭"
            },
            {
                name: "Isabella Garcia",
                gender: "female",
                country: "France",
                flag: "🇫🇷"
            },
            {
                name: "Ethan Thomas",
                gender: "male",
                country: "Singapore",
                flag: "🇸🇬"
            },
            {
                name: "Charlotte Moore",
                gender: "female",
                country: "Netherlands",
                flag: "🇳🇱"
            },
            {
                name: "Noah White",
                gender: "male",
                country: "South Africa",
                flag: "🇿🇦"
            },
            {
                name: "Grace Thompson",
                gender: "female",
                country: "Nigeria",
                flag: "🇳🇬"
            },
            {
                name: "Alexander Lee",
                gender: "male",
                country: "Japan",
                flag: "🇯🇵"
            },
            {
                name: "Mia Robinson",
                gender: "female",
                country: "New Zealand",
                flag: "🇳🇿"
            },
            {
                name: "Lucas Martin",
                gender: "male",
                country: "Ireland",
                flag: "🇮🇪"
            },
            {
                name: "Emily Clark",
                gender: "female",
                country: "Sweden",
                flag: "🇸🇪"
            }
        ];

        const amounts = [
            250, 450, 750, 1200, 1800, 2500,
            3200, 4500, 5800, 7200, 9500,
            12000, 15000, 18500, 22000
        ];

        const positions = [
            "top-left",
            "top-right",
            "bottom-left",
            "bottom-right"
        ];

        let previousInvestor = -1;
        let previousPosition = -1;
        let notificationTimer;

        function randomIndex(max) {
            return Math.floor(Math.random() * max);
        }

        function formatAmount(amount) {
            return "$" + amount.toLocaleString("en-US", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function showNotification() {

            let investorIndex;

            do {
                investorIndex = randomIndex(investors.length);
            } while (investorIndex === previousInvestor);

            previousInvestor = investorIndex;

            const investor = investors[investorIndex];

            let positionIndex;

            do {
                positionIndex = randomIndex(positions.length);
            } while (positionIndex === previousPosition);

            previousPosition = positionIndex;

            const position = positions[positionIndex];

            const type = Math.random() < 0.5 ? "Deposit" : "Withdrawal";

            const amount = amounts[randomIndex(amounts.length)];

            const avatar = document.getElementById("activityAvatar");
            const typeElement = document.getElementById("activityType");
            const nameElement = document.getElementById("activityName");
            const description = document.getElementById("activityDescription");
            const location = document.getElementById("activityLocation");
            const time = document.getElementById("activityTime");

            toast.classList.remove("show");
            toast.className = "activity-toast " + position;

            avatar.innerHTML = investor.gender === "female" ?
                '<i class="ri-user-heart-line"></i>' :
                '<i class="ri-user-line"></i>';

            typeElement.textContent = "Simulated " + type;
            nameElement.textContent = investor.name;
            description.innerHTML =
                (type === "Deposit" ? "Illustrative deposit of " : "Illustrative withdrawal of ") +
                '<span class="activity-amount">' +
                formatAmount(amount) +
                '</span>';
            location.textContent = investor.flag + " " + investor.country;
            time.textContent = "Sample transaction";

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toast.classList.add("show");
                });
            });

            clearTimeout(notificationTimer);
            notificationTimer = setTimeout(() => {
                toast.classList.remove("show");
            }, 5000);
        }

        setTimeout(showNotification, 2500);
        setInterval(showNotification, 11000);

    })();
</script>


<!-- FIXED MESSAGES STACK ON TOP OF CUSTOMER CARE & BACK TO TOP -->
<?php
require_once('connect.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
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
if ($isClientLoggedIn && isset($conn)) {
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

$isMessagesActive = (basename((string)($_SERVER['PHP_SELF'] ?? '')) === 'messages.php');
?>

<style>
    .floating-tools {
        position: fixed;
        bottom: 84px;
        left: 24px;
        right: 24px;
        z-index: 99990;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        pointer-events: none;
    }

    .gca-support-stack {
        display: inline-flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        pointer-events: auto;
        max-width: calc(100vw - 92px);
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
        max-width: min(320px, calc(100vw - 88px));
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

    /* Customer Care */
    .customer-care {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 50px;
        background: rgba(15, 15, 15, 0.94);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(214, 181, 109, 0.35);
        color: #E9D49A;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        transition: all .3s ease;
        white-space: nowrap;
    }

    .customer-care:hover {
        background: linear-gradient(135deg, #E9D49A, #D6B56D);
        color: #080808;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(214, 181, 109, 0.22);
    }

    .customer-care i {
        font-size: 18px;
    }

    /* Back to Top */
    .back-to-top {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #E9D49A, #D6B56D, #A8873E);
        color: #080808;
        border: none;
        font-size: 21px;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
        transition: all .3s ease;
        pointer-events: auto;
    }

    .back-to-top:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(214, 181, 109, 0.35);
    }

    /* Mobile & Tablet Responsiveness */
    @media(max-width: 640px) {
        .floating-tools {
            bottom: 76px;
            left: 14px;
            right: 14px;
            gap: 10px;
        }

        .gca-support-stack {
            gap: 8px;
            max-width: calc(100vw - 74px);
        }

        .gca-nav-msg-link,
        .customer-care {
            padding: 10px 15px;
            font-size: 12px;
        }

        .customer-care i {
            font-size: 16px;
        }

        .back-to-top {
            width: 42px;
            height: 42px;
            font-size: 18px;
        }
    }
</style>

<div class="floating-tools">
    <div class="gca-support-stack">
        <div id="gcaMessagesAuthAlert" class="gca-auth-alert-toast" role="alert" aria-live="polite">
            <i class="ri-lock-line"></i>
            <span>Log in first to access messages.</span>
            <button type="button" class="gca-auth-alert-close" id="gcaMessagesAlertClose" aria-label="Dismiss alert">&times;</button>
        </div>

        <a
            href="messages.php"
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

        <!-- Customer Care Email Link -->
        <a
            href="mailto:support@yourdomain.com?subject=Customer%20Support%20Enquiry"
            class="customer-care">
            <i class="ri-customer-service-2-line"></i>
            <span>Customer Care</span>
        </a>
    </div>

    <!-- Back to Top -->
    <button
        type="button"
        class="back-to-top"
        id="backToTop"
        aria-label="Back to top"
        title="Back to top">
        <i class="ri-arrow-up-line"></i>
    </button>
</div>

<script>
    (function() {
        const backToTop = document.getElementById("backToTop");
        if (backToTop) {
            backToTop.addEventListener("click", function() {
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            });
        }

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


<div style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 9999; height: 62px; background-color: #FFFFFF; overflow: hidden; box-sizing: border-box; border-top: 1px solid #d4c39a; box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.14), inset 0 -20px 0 0 #f8f6f0; padding: 0px; margin: 0px; width: 100%; text-align: right; line-height: 14px; font-size: 12px; font-feature-settings: normal; text-size-adjust: 100%;">
    <div style="height: 42px; padding: 0px; margin: 0px; width: 100%;">
        <iframe src="https://widget.coinlib.io/widget?type=horizontal_v2&theme=light&pref_coin_id=1505&invert_hover=" width="100%" height="42px" scrolling="auto" marginwidth="0" marginheight="0" frameborder="0" border="0" style="border:0;margin:0;padding:0;display:block;"></iframe>
    </div>
    <div style="color: #555555; line-height: 14px; font-weight: 400; font-size: 11px; box-sizing: border-box; padding: 3px 10px; width: 100%; font-family: Verdana, Tahoma, Arial, sans-serif; background-color: #f8f6f0; border-top: 1px solid rgba(214, 181, 109, 0.25);">
        <a href="https://coinlib.io" target="_blank" rel="nofollow" style="font-weight: 600; color: #8a6922; text-decoration: none; font-size: 11px;">Coinlib</a>
    </div>
</div>