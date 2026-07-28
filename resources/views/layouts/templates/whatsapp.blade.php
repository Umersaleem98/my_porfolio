<style>
    .whatsapp-widget,
    .whatsapp-widget * {
        box-sizing: border-box;
    }

    .whatsapp-widget {
        position: fixed;
        right: 28px;
        bottom: 28px;
        z-index: 1040;
        display: flex;
        align-items: center;
        gap: 14px;
        font-family: var(--default-font, Arial, sans-serif);
    }

    /* Floating information card */
    .whatsapp-chat-info {
        position: relative;
        width: 250px;
        padding: 14px 18px;
        color: #1f2937;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(0, 0, 0, 0.07);
        border-radius: 14px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.16);
        opacity: 0;
        visibility: hidden;
        transform: translateX(15px);
        transition:
            opacity 0.3s ease,
            visibility 0.3s ease,
            transform 0.3s ease;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    .whatsapp-chat-info::after {
        position: absolute;
        top: 50%;
        right: -8px;
        width: 16px;
        height: 16px;
        content: "";
        background: rgba(255, 255, 255, 0.96);
        border-top: 1px solid rgba(0, 0, 0, 0.07);
        border-right: 1px solid rgba(0, 0, 0, 0.07);
        transform: translateY(-50%) rotate(45deg);
    }

    .whatsapp-widget:hover .whatsapp-chat-info,
    .whatsapp-widget:focus-within .whatsapp-chat-info {
        opacity: 1;
        visibility: visible;
        transform: translateX(0);
    }

    .whatsapp-chat-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 5px;
    }

    .whatsapp-online-dot {
        position: relative;
        width: 9px;
        height: 9px;
        flex: 0 0 9px;
        background: #25d366;
        border-radius: 50%;
        box-shadow: 0 0 0 4px rgba(37, 211, 102, 0.14);
    }

    .whatsapp-chat-title {
        margin: 0;
        color: #111827;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.3;
    }

    .whatsapp-chat-message {
        margin: 0;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.55;
    }

    /* WhatsApp floating button */
    .whatsapp-button-wrapper {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .whatsapp-button {
        position: relative;
        width: 64px;
        height: 64px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        text-decoration: none !important;
        background: linear-gradient(145deg, #2ee66b, #19b953);
        border: 3px solid rgba(255, 255, 255, 0.92);
        border-radius: 50%;
        box-shadow:
            0 10px 28px rgba(37, 211, 102, 0.38),
            0 3px 8px rgba(0, 0, 0, 0.18);
        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            background 0.3s ease;
        animation: whatsapp-pulse 2s infinite;
    }

    .whatsapp-button:hover,
    .whatsapp-button:focus {
        color: #ffffff;
        text-decoration: none;
        background: linear-gradient(145deg, #25d366, #128c4a);
        box-shadow:
            0 14px 35px rgba(37, 211, 102, 0.5),
            0 4px 10px rgba(0, 0, 0, 0.2);
        outline: none;
        transform: translateY(-4px) scale(1.05);
    }

    .whatsapp-button:focus-visible {
        outline: 3px solid rgba(37, 211, 102, 0.32);
        outline-offset: 4px;
    }

    .whatsapp-button i {
        font-size: 32px;
        line-height: 1;
    }

    .whatsapp-notification {
        position: absolute;
        top: -2px;
        right: -2px;
        width: 19px;
        height: 19px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background: #ef4444;
        border: 2px solid #ffffff;
        border-radius: 50%;
        font-size: 10px;
        font-weight: 700;
    }

    .whatsapp-floating-text {
        margin: 7px 0 0;
        color: #374151;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        text-shadow: 0 1px 3px rgba(255, 255, 255, 0.85);
    }

    @keyframes whatsapp-pulse {
        0% {
            box-shadow:
                0 0 0 0 rgba(37, 211, 102, 0.55),
                0 10px 28px rgba(37, 211, 102, 0.38);
        }

        70% {
            box-shadow:
                0 0 0 18px rgba(37, 211, 102, 0),
                0 10px 28px rgba(37, 211, 102, 0.38);
        }

        100% {
            box-shadow:
                0 0 0 0 rgba(37, 211, 102, 0),
                0 10px 28px rgba(37, 211, 102, 0.38);
        }
    }

    /* Tablet and mobile */
    @media (max-width: 767.98px) {
        .whatsapp-widget {
            right: 18px;
            bottom: 20px;
        }

        .whatsapp-chat-info {
            display: none;
        }

        .whatsapp-button {
            width: 58px;
            height: 58px;
        }

        .whatsapp-button i {
            font-size: 29px;
        }

        .whatsapp-floating-text {
            padding: 4px 8px;
            color: #ffffff;
            background: #128c4a;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .whatsapp-button {
            animation: none;
        }

        .whatsapp-button,
        .whatsapp-chat-info {
            transition: none;
        }
    }
</style>

<!-- WhatsApp Floating Chat -->
<div class="whatsapp-widget">

    <!-- Chat Information -->
    <div class="whatsapp-chat-info" aria-hidden="true">
        <div class="whatsapp-chat-header">
            <span class="whatsapp-online-dot"></span>

            <h4 class="whatsapp-chat-title">
                Live WhatsApp Chat
            </h4>
        </div>

        <p class="whatsapp-chat-message">
            Hi! Have a software project in mind? Message me to discuss
            your requirements and get a professional consultation.
        </p>
    </div>

    <!-- Floating Button -->
    <div class="whatsapp-button-wrapper">
        <a
            href="https://wa.me/923122096659?text=Hello%20Umer%20Saleem%2C%20I%20visited%20your%20portfolio%20and%20would%20like%20to%20discuss%20a%20software%20development%20project.%20Please%20let%20me%20know%20when%20you%20are%20available."
            class="whatsapp-button"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Chat with Umer Saleem on WhatsApp"
            title="Start a WhatsApp conversation"
        >
            <i class="bi bi-whatsapp" aria-hidden="true"></i>

            <span class="whatsapp-notification">
                1
            </span>
        </a>

        <p class="whatsapp-floating-text">
            Live Chat
        </p>
    </div>

</div>
<!-- End WhatsApp Floating Chat -->
