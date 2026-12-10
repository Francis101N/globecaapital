<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Button</title>

    <style>
        .support-btn {
            position: fixed;
            bottom: 30px;
            left: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #2e95c4;
            color: #ffffff;
            padding: 14px 20px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 15px 40px rgba(46, 149, 196, 0.35);
            transition: all 0.35s ease;
            z-index: 9999;
            animation: float 2.5s ease-in-out infinite;
        }

        .support-btn svg {
            width: 22px;
            height: 22px;
        }

        .support-btn:hover {
            background: #1f7da0;
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 20px 50px rgba(46, 149, 196, 0.45);
        }

        .support-btn span {
            white-space: nowrap;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0); }
        }
    </style>
</head>

<body>

    <!-- Support Button -->
    <a id="supportLink"
       class="support-btn"
       target="_blank"
       aria-label="Contact Customer Support">

        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M21.75 12a9.75 9.75 0 11-19.5 0 9.75 9.75 0 0119.5 0z" />
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M8.25 10.5h.008v.008H8.25V10.5zm7.5 0h.008v.008h-.008V10.5zM12 15.75c1.657 0 3-1.343 3-3h-6c0 1.657 1.343 3 3 3z" />
        </svg>

        <span>Customer Support</span>
    </a>

    <!-- Device Detection Script -->
    <script>
        const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
        const supportLink = document.getElementById("supportLink");

        if (isMobile) {
            // Mobile → open mail app
            supportLink.href =
                "mailto:Sovereignnexarcapitalsupportte@gmail.com?subject=Customer Support";
        } else {
            // Desktop → Gmail Web compose
            supportLink.href =
                "https://mail.google.com/mail/?view=cm&to=Sovereignnexarcapitalsupportte@gmail.com";
        }
    </script>

</body>
</html>
