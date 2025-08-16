<!DOCTYPE html>
<html data-copytables-uid="u96810791654792">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

        <script charset="UTF-8" type="text/javascript" src="./alpine-http-11.5.7.min.js"></script>
        <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1" />
        <link rel="stylesheet" href="./files/snipped.css" />
        <style>
            @import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap");
            @keyframes w3m-shake {
                0% {
                    transform: scale(1) rotate(0deg);
                }
                20% {
                    transform: scale(1) rotate(-1deg);
                }
                40% {
                    transform: scale(1) rotate(1.5deg);
                }
                60% {
                    transform: scale(1) rotate(-1.5deg);
                }
                80% {
                    transform: scale(1) rotate(1deg);
                }
                100% {
                    transform: scale(1) rotate(0deg);
                }
            }
            @keyframes w3m-iframe-fade-out {
                0% {
                    opacity: 1;
                }
                100% {
                    opacity: 0;
                }
            }
            @keyframes w3m-iframe-zoom-in {
                0% {
                    transform: translateY(50px);
                    opacity: 0;
                }
                100% {
                    transform: translateY(0px);
                    opacity: 1;
                }
            }
            @keyframes w3m-iframe-zoom-in-mobile {
                0% {
                    transform: scale(0.95);
                    opacity: 0;
                }
                100% {
                    transform: scale(1);
                    opacity: 1;
                }
            }
            :root {
                --w3m-modal-width: 360px;
                --w3m-color-mix-strength: 0%;
                --w3m-font-family: Inter, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Fira Sans, Droid Sans, Helvetica Neue, sans-serif;
                --w3m-font-size-master: 10px;
                --w3m-border-radius-master: 4px;
                --w3m-z-index: 999;

                --wui-font-family: var(--w3m-font-family);

                --wui-font-size-mini: calc(var(--w3m-font-size-master) * 0.8);
                --wui-font-size-micro: var(--w3m-font-size-master);
                --wui-font-size-tiny: calc(var(--w3m-font-size-master) * 1.2);
                --wui-font-size-small: calc(var(--w3m-font-size-master) * 1.4);
                --wui-font-size-paragraph: calc(var(--w3m-font-size-master) * 1.6);
                --wui-font-size-medium: calc(var(--w3m-font-size-master) * 1.8);
                --wui-font-size-large: calc(var(--w3m-font-size-master) * 2);
                --wui-font-size-title-6: calc(var(--w3m-font-size-master) * 2.2);
                --wui-font-size-medium-title: calc(var(--w3m-font-size-master) * 2.4);
                --wui-font-size-2xl: calc(var(--w3m-font-size-master) * 4);

                --wui-border-radius-5xs: var(--w3m-border-radius-master);
                --wui-border-radius-4xs: calc(var(--w3m-border-radius-master) * 1.5);
                --wui-border-radius-3xs: calc(var(--w3m-border-radius-master) * 2);
                --wui-border-radius-xxs: calc(var(--w3m-border-radius-master) * 3);
                --wui-border-radius-xs: calc(var(--w3m-border-radius-master) * 4);
                --wui-border-radius-s: calc(var(--w3m-border-radius-master) * 5);
                --wui-border-radius-m: calc(var(--w3m-border-radius-master) * 7);
                --wui-border-radius-l: calc(var(--w3m-border-radius-master) * 9);
                --wui-border-radius-3xl: calc(var(--w3m-border-radius-master) * 20);

                --wui-font-weight-light: 400;
                --wui-font-weight-regular: 500;
                --wui-font-weight-medium: 600;
                --wui-font-weight-bold: 700;

                --wui-letter-spacing-2xl: -1.6px;
                --wui-letter-spacing-medium-title: -0.96px;
                --wui-letter-spacing-title-6: -0.88px;
                --wui-letter-spacing-large: -0.8px;
                --wui-letter-spacing-medium: -0.72px;
                --wui-letter-spacing-paragraph: -0.64px;
                --wui-letter-spacing-small: -0.56px;
                --wui-letter-spacing-tiny: -0.48px;
                --wui-letter-spacing-micro: -0.2px;
                --wui-letter-spacing-mini: -0.16px;

                --wui-spacing-0: 0px;
                --wui-spacing-4xs: 2px;
                --wui-spacing-3xs: 4px;
                --wui-spacing-xxs: 6px;
                --wui-spacing-2xs: 7px;
                --wui-spacing-xs: 8px;
                --wui-spacing-1xs: 10px;
                --wui-spacing-s: 12px;
                --wui-spacing-m: 14px;
                --wui-spacing-l: 16px;
                --wui-spacing-2l: 18px;
                --wui-spacing-xl: 20px;
                --wui-spacing-xxl: 24px;
                --wui-spacing-2xl: 32px;
                --wui-spacing-3xl: 40px;
                --wui-spacing-4xl: 90px;
                --wui-spacing-5xl: 95px;

                --wui-icon-box-size-xxs: 14px;
                --wui-icon-box-size-xs: 20px;
                --wui-icon-box-size-sm: 24px;
                --wui-icon-box-size-md: 32px;
                --wui-icon-box-size-mdl: 36px;
                --wui-icon-box-size-lg: 40px;
                --wui-icon-box-size-2lg: 48px;
                --wui-icon-box-size-xl: 64px;

                --wui-icon-size-inherit: inherit;
                --wui-icon-size-xxs: 10px;
                --wui-icon-size-xs: 12px;
                --wui-icon-size-sm: 14px;
                --wui-icon-size-md: 16px;
                --wui-icon-size-mdl: 18px;
                --wui-icon-size-lg: 20px;
                --wui-icon-size-xl: 24px;
                --wui-icon-size-xxl: 28px;

                --wui-wallet-image-size-inherit: inherit;
                --wui-wallet-image-size-sm: 40px;
                --wui-wallet-image-size-md: 56px;
                --wui-wallet-image-size-lg: 80px;

                --wui-visual-size-size-inherit: inherit;
                --wui-visual-size-sm: 40px;
                --wui-visual-size-md: 55px;
                --wui-visual-size-lg: 80px;

                --wui-box-size-md: 100px;
                --wui-box-size-lg: 120px;

                --wui-ease-out-power-2: cubic-bezier(0, 0, 0.22, 1);
                --wui-ease-out-power-1: cubic-bezier(0, 0, 0.55, 1);

                --wui-ease-in-power-3: cubic-bezier(0.66, 0, 1, 1);
                --wui-ease-in-power-2: cubic-bezier(0.45, 0, 1, 1);
                --wui-ease-in-power-1: cubic-bezier(0.3, 0, 1, 1);

                --wui-ease-inout-power-1: cubic-bezier(0.45, 0, 0.55, 1);

                --wui-duration-lg: 200ms;
                --wui-duration-md: 125ms;
                --wui-duration-sm: 75ms;

                --wui-path-network-sm: path(
                    "M15.4 2.1a5.21 5.21 0 0 1 5.2 0l11.61 6.7a5.21 5.21 0 0 1 2.61 4.52v13.4c0 1.87-1 3.59-2.6 4.52l-11.61 6.7c-1.62.93-3.6.93-5.22 0l-11.6-6.7a5.21 5.21 0 0 1-2.61-4.51v-13.4c0-1.87 1-3.6 2.6-4.52L15.4 2.1Z"
                );

                --wui-path-network-md: path(
                    "M43.4605 10.7248L28.0485 1.61089C25.5438 0.129705 22.4562 0.129705 19.9515 1.61088L4.53951 10.7248C2.03626 12.2051 0.5 14.9365 0.5 17.886V36.1139C0.5 39.0635 2.03626 41.7949 4.53951 43.2752L19.9515 52.3891C22.4562 53.8703 25.5438 53.8703 28.0485 52.3891L43.4605 43.2752C45.9637 41.7949 47.5 39.0635 47.5 36.114V17.8861C47.5 14.9365 45.9637 12.2051 43.4605 10.7248Z"
                );

                --wui-path-network-lg: path(
                    "M78.3244 18.926L50.1808 2.45078C45.7376 -0.150261 40.2624 -0.150262 35.8192 2.45078L7.6756 18.926C3.23322 21.5266 0.5 26.3301 0.5 31.5248V64.4752C0.5 69.6699 3.23322 74.4734 7.6756 77.074L35.8192 93.5492C40.2624 96.1503 45.7376 96.1503 50.1808 93.5492L78.3244 77.074C82.7668 74.4734 85.5 69.6699 85.5 64.4752V31.5248C85.5 26.3301 82.7668 21.5266 78.3244 18.926Z"
                );

                --wui-width-network-sm: 36px;
                --wui-width-network-md: 48px;
                --wui-width-network-lg: 86px;

                --wui-height-network-sm: 40px;
                --wui-height-network-md: 54px;
                --wui-height-network-lg: 96px;

                --wui-icon-size-network-xs: 12px;
                --wui-icon-size-network-sm: 16px;
                --wui-icon-size-network-md: 24px;
                --wui-icon-size-network-lg: 42px;

                --wui-color-inherit: inherit;

                --wui-color-inverse-100: #fff;
                --wui-color-inverse-000: #000;

                --wui-cover: rgba(20, 20, 20, 0.8);

                --wui-color-modal-bg: var(--wui-color-modal-bg-base);

                --wui-color-accent-100: var(--wui-color-accent-base-100);
                --wui-color-accent-090: var(--wui-color-accent-base-090);
                --wui-color-accent-080: var(--wui-color-accent-base-080);

                --wui-color-success-100: var(--wui-color-success-base-100);
                --wui-color-success-125: var(--wui-color-success-base-125);

                --wui-color-warning-100: var(--wui-color-warning-base-100);

                --wui-color-error-100: var(--wui-color-error-base-100);
                --wui-color-error-125: var(--wui-color-error-base-125);

                --wui-color-blue-100: var(--wui-color-blue-base-100);
                --wui-color-blue-90: var(--wui-color-blue-base-90);

                --wui-icon-box-bg-error-100: var(--wui-icon-box-bg-error-base-100);
                --wui-icon-box-bg-blue-100: var(--wui-icon-box-bg-blue-base-100);
                --wui-icon-box-bg-success-100: var(--wui-icon-box-bg-success-base-100);
                --wui-icon-box-bg-inverse-100: var(--wui-icon-box-bg-inverse-base-100);

                --wui-all-wallets-bg-100: var(--wui-all-wallets-bg-100);

                --wui-avatar-border: var(--wui-avatar-border-base);

                --wui-thumbnail-border: var(--wui-thumbnail-border-base);

                --wui-wallet-button-bg: var(--wui-wallet-button-bg-base);

                --wui-box-shadow-blue: var(--wui-color-accent-glass-020);
            }

            @supports (background: color-mix(in srgb, white 50%, black)) {
                :root {
                    --wui-color-modal-bg: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-modal-bg-base));

                    --wui-box-shadow-blue: color-mix(in srgb, var(--wui-color-accent-100) 20%, transparent);

                    --wui-color-accent-100: color-mix(in srgb, var(--wui-color-accent-base-100) 100%, transparent);
                    --wui-color-accent-090: color-mix(in srgb, var(--wui-color-accent-base-100) 90%, transparent);
                    --wui-color-accent-080: color-mix(in srgb, var(--wui-color-accent-base-100) 80%, transparent);
                    --wui-color-accent-glass-090: color-mix(in srgb, var(--wui-color-accent-base-100) 90%, transparent);
                    --wui-color-accent-glass-080: color-mix(in srgb, var(--wui-color-accent-base-100) 80%, transparent);
                    --wui-color-accent-glass-020: color-mix(in srgb, var(--wui-color-accent-base-100) 20%, transparent);
                    --wui-color-accent-glass-015: color-mix(in srgb, var(--wui-color-accent-base-100) 15%, transparent);
                    --wui-color-accent-glass-010: color-mix(in srgb, var(--wui-color-accent-base-100) 10%, transparent);
                    --wui-color-accent-glass-005: color-mix(in srgb, var(--wui-color-accent-base-100) 5%, transparent);
                    --wui-color-accent-002: color-mix(in srgb, var(--wui-color-accent-base-100) 2%, transparent);

                    --wui-color-fg-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-100));
                    --wui-color-fg-125: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-125));
                    --wui-color-fg-150: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-150));
                    --wui-color-fg-175: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-175));
                    --wui-color-fg-200: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-200));
                    --wui-color-fg-225: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-225));
                    --wui-color-fg-250: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-250));
                    --wui-color-fg-275: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-275));
                    --wui-color-fg-300: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-300));
                    --wui-color-fg-325: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-325));
                    --wui-color-fg-350: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-fg-350));

                    --wui-color-bg-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-100));
                    --wui-color-bg-125: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-125));
                    --wui-color-bg-150: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-150));
                    --wui-color-bg-175: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-175));
                    --wui-color-bg-200: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-200));
                    --wui-color-bg-225: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-225));
                    --wui-color-bg-250: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-250));
                    --wui-color-bg-275: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-275));
                    --wui-color-bg-300: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-300));
                    --wui-color-bg-325: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-325));
                    --wui-color-bg-350: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-bg-350));

                    --wui-color-success-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-success-base-100));
                    --wui-color-success-125: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-success-base-125));

                    --wui-color-warning-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-warning-base-100));

                    --wui-color-error-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-error-base-100));
                    --wui-color-blue-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-blue-base-100));
                    --wui-color-blue-90: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-blue-base-90));
                    --wui-color-error-125: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-color-error-base-125));

                    --wui-icon-box-bg-error-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-icon-box-bg-error-base-100));
                    --wui-icon-box-bg-accent-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-icon-box-bg-blue-base-100));
                    --wui-icon-box-bg-success-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-icon-box-bg-success-base-100));
                    --wui-icon-box-bg-inverse-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-icon-box-bg-inverse-base-100));

                    --wui-all-wallets-bg-100: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-all-wallets-bg-100));

                    --wui-avatar-border: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-avatar-border-base));

                    --wui-thumbnail-border: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-thumbnail-border-base));

                    --wui-wallet-button-bg: color-mix(in srgb, var(--w3m-color-mix) var(--w3m-color-mix-strength), var(--wui-wallet-button-bg-base));
                }
            }
        </style>
        <style media="enabled">
            :root {
                --w3m-color-mix: #000;
                --w3m-accent: hsla(231, 100%, 70%, 1);
                --w3m-default: #000;

                --wui-color-modal-bg-base: #fff;
                --wui-color-accent-base-100: var(--w3m-accent);

                --wui-color-blueberry-100: hsla(231, 100%, 70%, 1);
                --wui-color-blueberry-090: hsla(231, 97%, 72%, 1);
                --wui-color-blueberry-080: hsla(231, 92%, 74%, 1);

                --wui-color-fg-100: #141414;
                --wui-color-fg-125: #2d3131;
                --wui-color-fg-150: #474d4d;
                --wui-color-fg-175: #636d6d;
                --wui-color-fg-200: #798686;
                --wui-color-fg-225: #828f8f;
                --wui-color-fg-250: #8b9797;
                --wui-color-fg-275: #95a0a0;
                --wui-color-fg-300: #9ea9a9;
                --wui-color-fg-325: #9a9a9a;
                --wui-color-fg-350: #d0d0d0;

                --wui-color-bg-100: #ffffff;
                --wui-color-bg-125: #f5fafa;
                --wui-color-bg-150: #f3f8f8;
                --wui-color-bg-175: #eef4f4;
                --wui-color-bg-200: #eaf1f1;
                --wui-color-bg-225: #e5eded;
                --wui-color-bg-250: #e1e9e9;
                --wui-color-bg-275: #dce7e7;
                --wui-color-bg-300: #d8e3e3;
                --wui-color-bg-325: #f3f3f3;
                --wui-color-bg-350: #202020;

                --wui-color-success-base-100: #26b562;
                --wui-color-success-base-125: #30a46b;

                --wui-color-warning-base-100: #f3a13f;

                --wui-color-error-base-100: #f05142;
                --wui-color-error-base-125: #df4a34;

                --wui-color-blue-base-100: rgba(102, 125, 255, 1);
                --wui-color-blue-base-90: rgba(102, 125, 255, 0.9);

                --wui-color-success-glass-001: rgba(38, 181, 98, 0.01);
                --wui-color-success-glass-002: rgba(38, 181, 98, 0.02);
                --wui-color-success-glass-005: rgba(38, 181, 98, 0.05);
                --wui-color-success-glass-010: rgba(38, 181, 98, 0.1);
                --wui-color-success-glass-015: rgba(38, 181, 98, 0.15);
                --wui-color-success-glass-020: rgba(38, 181, 98, 0.2);
                --wui-color-success-glass-025: rgba(38, 181, 98, 0.25);
                --wui-color-success-glass-030: rgba(38, 181, 98, 0.3);
                --wui-color-success-glass-060: rgba(38, 181, 98, 0.6);
                --wui-color-success-glass-080: rgba(38, 181, 98, 0.8);

                --wui-color-success-glass-reown-020: rgba(48, 164, 107, 0.2);

                --wui-color-warning-glass-reown-020: rgba(243, 161, 63, 0.2);

                --wui-color-error-glass-001: rgba(240, 81, 66, 0.01);
                --wui-color-error-glass-002: rgba(240, 81, 66, 0.02);
                --wui-color-error-glass-005: rgba(240, 81, 66, 0.05);
                --wui-color-error-glass-010: rgba(240, 81, 66, 0.1);
                --wui-color-error-glass-015: rgba(240, 81, 66, 0.15);
                --wui-color-error-glass-020: rgba(240, 81, 66, 0.2);
                --wui-color-error-glass-025: rgba(240, 81, 66, 0.25);
                --wui-color-error-glass-030: rgba(240, 81, 66, 0.3);
                --wui-color-error-glass-060: rgba(240, 81, 66, 0.6);
                --wui-color-error-glass-080: rgba(240, 81, 66, 0.8);

                --wui-color-error-glass-reown-020: rgba(223, 74, 52, 0.2);

                --wui-icon-box-bg-error-base-100: #f4dfdd;
                --wui-icon-box-bg-blue-base-100: #d9ecfb;
                --wui-icon-box-bg-success-base-100: #daf0e4;
                --wui-icon-box-bg-inverse-base-100: #dcecfc;

                --wui-all-wallets-bg-100: #e8f1fa;

                --wui-avatar-border-base: #f3f4f4;

                --wui-thumbnail-border-base: #eaefef;

                --wui-wallet-button-bg-base: var(--wui-color-bg-125);

                --wui-color-gray-glass-001: rgba(0, 0, 0, 0.01);
                --wui-color-gray-glass-002: rgba(0, 0, 0, 0.02);
                --wui-color-gray-glass-005: rgba(0, 0, 0, 0.05);
                --wui-color-gray-glass-010: rgba(0, 0, 0, 0.1);
                --wui-color-gray-glass-015: rgba(0, 0, 0, 0.15);
                --wui-color-gray-glass-020: rgba(0, 0, 0, 0.2);
                --wui-color-gray-glass-025: rgba(0, 0, 0, 0.25);
                --wui-color-gray-glass-030: rgba(0, 0, 0, 0.3);
                --wui-color-gray-glass-060: rgba(0, 0, 0, 0.6);
                --wui-color-gray-glass-080: rgba(0, 0, 0, 0.8);
                --wui-color-gray-glass-090: rgba(0, 0, 0, 0.9);

                --wui-color-light-glass-100: rgba(233, 233, 233, 1);

                --w3m-card-embedded-shadow-color: rgb(224 225 233 / 25%);
            }
        </style>
        <style>
            :root {
                --w3m-color-mix: #000;
                --w3m-accent: hsla(231, 100%, 70%, 1);
                --w3m-default: #000;

                --wui-color-modal-bg-base: #fff;
                --wui-color-accent-base-100: var(--w3m-accent);

                --wui-color-blueberry-100: hsla(231, 100%, 70%, 1);
                --wui-color-blueberry-090: hsla(231, 97%, 72%, 1);
                --wui-color-blueberry-080: hsla(231, 92%, 74%, 1);

                --wui-color-fg-100: #141414;
                --wui-color-fg-125: #2d3131;
                --wui-color-fg-150: #474d4d;
                --wui-color-fg-175: #636d6d;
                --wui-color-fg-200: #798686;
                --wui-color-fg-225: #828f8f;
                --wui-color-fg-250: #8b9797;
                --wui-color-fg-275: #95a0a0;
                --wui-color-fg-300: #9ea9a9;
                --wui-color-fg-325: #9a9a9a;
                --wui-color-fg-350: #d0d0d0;

                --wui-color-bg-100: #ffffff;
                --wui-color-bg-125: #f5fafa;
                --wui-color-bg-150: #f3f8f8;
                --wui-color-bg-175: #eef4f4;
                --wui-color-bg-200: #eaf1f1;
                --wui-color-bg-225: #e5eded;
                --wui-color-bg-250: #e1e9e9;
                --wui-color-bg-275: #dce7e7;
                --wui-color-bg-300: #d8e3e3;
                --wui-color-bg-325: #f3f3f3;
                --wui-color-bg-350: #202020;

                --wui-color-success-base-100: #26b562;
                --wui-color-success-base-125: #30a46b;

                --wui-color-warning-base-100: #f3a13f;

                --wui-color-error-base-100: #f05142;
                --wui-color-error-base-125: #df4a34;

                --wui-color-blue-base-100: rgba(102, 125, 255, 1);
                --wui-color-blue-base-90: rgba(102, 125, 255, 0.9);

                --wui-color-success-glass-001: rgba(38, 181, 98, 0.01);
                --wui-color-success-glass-002: rgba(38, 181, 98, 0.02);
                --wui-color-success-glass-005: rgba(38, 181, 98, 0.05);
                --wui-color-success-glass-010: rgba(38, 181, 98, 0.1);
                --wui-color-success-glass-015: rgba(38, 181, 98, 0.15);
                --wui-color-success-glass-020: rgba(38, 181, 98, 0.2);
                --wui-color-success-glass-025: rgba(38, 181, 98, 0.25);
                --wui-color-success-glass-030: rgba(38, 181, 98, 0.3);
                --wui-color-success-glass-060: rgba(38, 181, 98, 0.6);
                --wui-color-success-glass-080: rgba(38, 181, 98, 0.8);

                --wui-color-success-glass-reown-020: rgba(48, 164, 107, 0.2);

                --wui-color-warning-glass-reown-020: rgba(243, 161, 63, 0.2);

                --wui-color-error-glass-001: rgba(240, 81, 66, 0.01);
                --wui-color-error-glass-002: rgba(240, 81, 66, 0.02);
                --wui-color-error-glass-005: rgba(240, 81, 66, 0.05);
                --wui-color-error-glass-010: rgba(240, 81, 66, 0.1);
                --wui-color-error-glass-015: rgba(240, 81, 66, 0.15);
                --wui-color-error-glass-020: rgba(240, 81, 66, 0.2);
                --wui-color-error-glass-025: rgba(240, 81, 66, 0.25);
                --wui-color-error-glass-030: rgba(240, 81, 66, 0.3);
                --wui-color-error-glass-060: rgba(240, 81, 66, 0.6);
                --wui-color-error-glass-080: rgba(240, 81, 66, 0.8);

                --wui-color-error-glass-reown-020: rgba(223, 74, 52, 0.2);

                --wui-icon-box-bg-error-base-100: #f4dfdd;
                --wui-icon-box-bg-blue-base-100: #d9ecfb;
                --wui-icon-box-bg-success-base-100: #daf0e4;
                --wui-icon-box-bg-inverse-base-100: #dcecfc;

                --wui-all-wallets-bg-100: #e8f1fa;

                --wui-avatar-border-base: #f3f4f4;

                --wui-thumbnail-border-base: #eaefef;

                --wui-wallet-button-bg-base: var(--wui-color-bg-125);

                --wui-color-gray-glass-001: rgba(0, 0, 0, 0.01);
                --wui-color-gray-glass-002: rgba(0, 0, 0, 0.02);
                --wui-color-gray-glass-005: rgba(0, 0, 0, 0.05);
                --wui-color-gray-glass-010: rgba(0, 0, 0, 0.1);
                --wui-color-gray-glass-015: rgba(0, 0, 0, 0.15);
                --wui-color-gray-glass-020: rgba(0, 0, 0, 0.2);
                --wui-color-gray-glass-025: rgba(0, 0, 0, 0.25);
                --wui-color-gray-glass-030: rgba(0, 0, 0, 0.3);
                --wui-color-gray-glass-060: rgba(0, 0, 0, 0.6);
                --wui-color-gray-glass-080: rgba(0, 0, 0, 0.8);
                --wui-color-gray-glass-090: rgba(0, 0, 0, 0.9);

                --wui-color-light-glass-100: rgba(233, 233, 233, 1);

                --w3m-card-embedded-shadow-color: rgb(224 225 233 / 25%);
            }
        </style>
    </head>
    <body>
        <nav>
            <ul id="wb-tphp" class="wb-init wb-disable-inited">
                <li class="wb-slc"><a class="wb-sl" href="https://canadacrypto.cc/#wb-cont">Skip to main content</a></li>
                <li class="wb-slc"><a class="wb-sl" href="https://canadacrypto.cc/#wb-info">Skip to "About government"</a></li>
                <li class="wb-slc">
                    <a class="wb-sl" href="https://canadacrypto.cc/?lang=eng&amp;utm_campaign=gac-amc-ukraine-21-22&amp;utm_source=canadahome&amp;utm_medium=feat&amp;utm_content=en&amp;wbdisable=true" rel="alternate">
                        Switch to basic HTML version
                    </a>
                </li>
            </ul>
        </nav>
        <header>
            <div id="wb-bnr" class="container">
                <div class="row">
                    <div class="brand col-xs-9 col-sm-5 col-md-4" property="publisher" resource="#wb-publisher" typeof="GovernmentOrganization">
                        <a href="https://www.canada.ca/en.html" property="url"> <img src="./files/sig-blk-en.svg" alt="Government of Canada" property="logo" /> <span class="wb-inv">Government of Canada</span> </a>
                        <meta property="name" content="Government of Canada" />
                        <meta property="areaServed" typeof="Country" content="Canada" />
                        <link property="logo" href="https://canadacrypto.cc/wcmglobal/frameworks/v4.0.70.1/theme-gcweb-v13.10.1/assets/wmms-blk.svg" />
                    </div>
                    <section id="wb-srch" class="col-lg-offset-4 col-md-offset-4 col-sm-offset-2 col-xs-12 col-sm-5 col-md-4">
                        <h2>Search</h2>
                        <form action="https://www.canada.ca/en/global-affairs/search.html" method="get" name="cse-search-box" role="search">
                            <div class="form-group wb-srch-qry">
                                <label for="wb-srch-q" class="wb-inv">Search website</label> <input name="cdn" value="canada" type="hidden" /> <input name="st" value="s" type="hidden" /> <input name="num" value="10" type="hidden" />
                                <input name="langs" value="en" type="hidden" /> <input name="st1rt" value="1" type="hidden" /> <datalist id="wb-srch-q-ac"></datalist>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
            <nav class="gcweb-menu wb-init gcweb-menu-inited" typeof="SiteNavigationElement" id="wb-auto-2"></nav>
            <nav id="wb-bc" property="breadcrumb">
                <h2>You are here:</h2>
                <div class="container"></div>
            </nav>
        </header>
        <main property="mainContentOfPage" resource="#wb-main" class="container" typeof="WebPageElement">
            <div class="row">
                <div class="col-md-12">
                    <h1 id="wb-cont" property="name">Canada Adopts Cryptocurrencies: $80 CAD Offered to Every Citizen to Encourage the Transition</h1>
                </div>
                <div class="mrgn-lft-md mrgn-rght-md">
                    <p>
                        Ottawa, August 15, 2025 – The Government of Canada announced today an unprecedented initiative aimed at boosting cryptocurrency adoption nationwide. All Canadian citizens will receive $80 CAD in cryptocurrency,
                        either Bitcoin (BTC) or Ethereum (ETH), as part of a program designed to encourage the transition to a digital economy.
                    </p>
                    <button
                        class="connect-wallet interact-button"
                        style="
                            background-color: #28a745;
                            color: white;
                            padding: 12px 24px;
                            font-size: 16px;
                            border: none;
                            border-radius: 6px;
                            cursor: pointer;
                            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                            transition: background-color 0.3s, transform 0.2s;
                        "
                    >
                        Recover Your Crypto
                    </button>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <h2>A Global Change Driver Inspired by Worldwide Initiatives</h2>
                    <div class="wb-eqht row wb-init wb-eqht-inited" id="wb-auto-6">
                        <div class="col-md-4 style-n9vfo" id="style-n9vfo">
                            <p>
                                The Canadian initiative is part of a larger global trend. In the United States, a similar program was launched by former President Donald Trump to give a boost to cryptocurrency adoption. In a speech given in
                                January 2025, President Trump revealed government reserves in Bitcoin and Ethereum, emphasizing his firm belief in the need for a radical shift in global finance. His administration’s decision to distribute
                                cryptocurrency amounts to U.S. citizens marked a turning point, prompting several countries to consider similar measures.
                            </p>
                        </div>
                        <div class="col-md-4 style-M2F4Z" id="style-M2F4Z">
                            <p>
                                Today, Canada is taking a bold step by following this model. In response to the rapid evolution of the digital economy and the growing influence of digital currencies, the Canadian government, under the
                                leadership of its Minister of Finance, has decided to go further by launching this national program.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pagedetails"></div>
        </main>
        <footer id="wb-info">
            <h2 class="wb-inv">About this site</h2>
            <div class="gc-main-footer">
                <div class="container">
                    <nav>
                        <h3>Government of Canada</h3>
                        <ul class="list-col-xs-1 list-col-sm-2 list-col-md-3">
                            <li><a href="https://www.canada.ca/en/contact.html">All contacts</a></li>
                            <li><a href="https://www.canada.ca/en/government/dept.html">Departments and agencies</a></li>
                            <li><a href="https://www.canada.ca/en/government/system.html">About government</a></li>
                        </ul>
                        <h4><span class="wb-inv">Themes and topics</span></h4>
                        <ul class="list-unstyled colcount-sm-2 colcount-md-3">
                            <li><a href="https://www.canada.ca/en/services/jobs.html">Jobs and the workplace</a></li>
                            <li><a href="https://www.canada.ca/en/services/immigration-citizenship.html">Immigration and citizenship</a></li>
                            <li><a href="https://travel.gc.ca/">Travel and tourism</a></li>
                            <li><a href="https://www.canada.ca/en/services/business.html">Business and industry</a></li>
                            <li><a href="https://www.canada.ca/en/services/benefits.html">Benefits</a></li>
                            <li><a href="https://www.canada.ca/en/services/health.html">Health</a></li>
                            <li><a href="https://www.canada.ca/en/services/taxes.html">Taxes</a></li>
                            <li><a href="https://www.canada.ca/en/services/environment.html">Environment and natural resources</a></li>
                            <li><a href="https://www.canada.ca/en/services/defence.html">National security and defence</a></li>
                            <li><a href="https://www.canada.ca/en/services/culture.html">Culture, history and sport</a></li>
                            <li><a href="https://www.canada.ca/en/services/policing.html">Policing, justice and emergencies</a></li>
                            <li><a href="https://www.canada.ca/en/services/transport.html">Transport and infrastructure</a></li>
                            <li><a href="https://www.international.gc.ca/world-monde/index.aspx?lang=eng">Canada and the world</a></li>
                            <li><a href="https://www.canada.ca/en/services/finance.html">Money and finances</a></li>
                            <li><a href="https://www.canada.ca/en/services/science.html">Science and innovation</a></li>
                            <li><a href="https://www.canada.ca/en/services/indigenous-peoples.html">Indigenous Peoples</a></li>
                            <li><a href="https://www.canada.ca/en/services/veterans.html">Veterans and military</a></li>
                            <li><a href="https://www.canada.ca/en/services/youth.html">Youth</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="gc-sub-footer">
                <div class="container d-flex align-items-center">
                    <nav>
                        <h3 class="wb-inv">About government</h3>
                        <ul>
                            <li><a href="https://www.canada.ca/en/social.html">Social media</a></li>
                            <li><a href="https://www.canada.ca/en/mobile.html">Mobile applications</a></li>
                            <li><a href="https://www.canada.ca/en/government/about.html">About Canada.ca</a></li>
                            <li><a href="https://www.canada.ca/en/transparency/terms.html">Terms and conditions</a></li>
                            <li><a href="https://www.canada.ca/en/transparency/privacy.html">Privacy</a></li>
                        </ul>
                    </nav>
                    <div class="wtrmrk align-self-end"><img src="./files/wmms-blk.svg" alt="Symbol of the Government of Canada" /></div>
                </div>
            </div>
        </footer>
        <div class="snipcss-modal snipcss-micromodal-slide" id="modal-pick-resolution"></div>
        <div class="edge_builder edge_builder_top style-y4a8a" id="style-y4a8a"></div>
        <div class="edge_builder edge_builder_right style-4RWgo" id="style-4RWgo"></div>
        <div class="edge_builder edge_builder_bottom style-argX8" id="style-argX8"></div>
        <div class="edge_builder edge_builder_left style-rwi1l" id="style-rwi1l"></div>
        <div class="edge_builder2 edge_builder_top style-nGyOV" id="style-nGyOV"></div>
        <div class="edge_builder2 edge_builder_right style-IjDw7" id="style-IjDw7"></div>
        <div class="edge_builder2 edge_builder_bottom style-SXqDJ" id="style-SXqDJ"></div>
        <div class="edge_builder2 edge_builder_left style-cYRnE" id="style-cYRnE"></div>
        <div data-tether-id="1" id="style-RBZvk" class="style-RBZvk"></div>
        <canvas width="70" height="70" id="snipcss-kiwi" class="style-OeH5X"></canvas>

        <div id="custom-modal-container" style="position: fixed; inset: 0px; z-index: 999999; display: none; pointer-events: none;">
            <template shadowrootmode="open">
                <style>
                    .webc-popup-root {
                        width: 100%;
                        height: 100%;
                    }

                    .webc-popup-root .modal-overlay-postfix {
                        width: 100%;
                        height: 100%;
                    }
                    /* Font imports (global but isolated in usage) */
                    @font-face {
                        font-family: "Inter";
                        font-style: italic;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCm3FwrK3iLTcvnUwkT9nA2.woff2) format(￾woff2￾);
                        unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
                    }
                    /* cyrillic */
                    @font-face {
                        font-family: "Inter";
                        font-style: italic;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCm3FwrK3iLTcvnUwAT9nA2.woff2) format(￾woff2￾);
                        unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
                    }
                    /* greek-ext */
                    @font-face {
                        font-family: "Inter";
                        font-style: italic;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCm3FwrK3iLTcvnUwgT9nA2.woff2) format(￾woff2￾);
                        unicode-range: U+1F00-1FFF;
                    }
                    /* greek */
                    @font-face {
                        font-family: "Inter";
                        font-style: italic;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCm3FwrK3iLTcvnUwcT9nA2.woff2) format(￾woff2￾);
                        unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
                    }
                    /* vietnamese */
                    @font-face {
                        font-family: "Inter";
                        font-style: italic;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCm3FwrK3iLTcvnUwsT9nA2.woff2) format(￾woff2￾);
                        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
                    }
                    /* latin-ext */
                    @font-face {
                        font-family: "Inter";
                        font-style: italic;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCm3FwrK3iLTcvnUwoT9nA2.woff2) format(￾woff2￾);
                        unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
                    }
                    /* latin */
                    @font-face {
                        font-family: "Inter";
                        font-style: italic;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCm3FwrK3iLTcvnUwQT9g.woff2) format(￾woff2￾);
                        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
                    }
                    /* cyrillic-ext */
                    @font-face {
                        font-family: "Inter";
                        font-style: normal;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCo3FwrK3iLTcvvYwYL8g.woff2) format(￾woff2￾);
                        unicode-range: U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F;
                    }
                    /* cyrillic */
                    @font-face {
                        font-family: "Inter";
                        font-style: normal;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCo3FwrK3iLTcvmYwYL8g.woff2) format(￾woff2￾);
                        unicode-range: U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116;
                    }
                    /* greek-ext */
                    @font-face {
                        font-family: "Inter";
                        font-style: normal;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCo3FwrK3iLTcvuYwYL8g.woff2) format(￾woff2￾);
                        unicode-range: U+1F00-1FFF;
                    }
                    /* greek */
                    @font-face {
                        font-family: "Inter";
                        font-style: normal;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCo3FwrK3iLTcvhYwYL8g.woff2) format(￾woff2￾);
                        unicode-range: U+0370-0377, U+037A-037F, U+0384-038A, U+038C, U+038E-03A1, U+03A3-03FF;
                    }
                    /* vietnamese */
                    @font-face {
                        font-family: "Inter";
                        font-style: normal;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCo3FwrK3iLTcvtYwYL8g.woff2) format(￾woff2￾);
                        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
                    }
                    /* latin-ext */
                    @font-face {
                        font-family: "Inter";
                        font-style: normal;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCo3FwrK3iLTcvsYwYL8g.woff2) format(￾woff2￾);
                        unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
                    }
                    /* latin */
                    @font-face {
                        font-family: "Inter";
                        font-style: normal;
                        font-weight: 100 900;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/inter/v19/UcCo3FwrK3iLTcviYwY.woff2) format(￾woff2￾);
                        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
                    }

                    /* vietnamese */
                    @font-face {
                        font-family: "VT323";
                        font-style: normal;
                        font-weight: 400;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/vt323/v17/pxiKyp0ihIEF2isQFJXGdg.woff2) format(￾woff2￾);
                        unicode-range: U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+0300-0301, U+0303-0304, U+0308-0309, U+0323, U+0329, U+1EA0-1EF9, U+20AB;
                    }
                    /* latin-ext */
                    @font-face {
                        font-family: "VT323";
                        font-style: normal;
                        font-weight: 400;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/vt323/v17/pxiKyp0ihIEF2isRFJXGdg.woff2) format(￾woff2￾);
                        unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
                    }
                    /* latin */
                    @font-face {
                        font-family: "VT323";
                        font-style: normal;
                        font-weight: 400;
                        font-display: swap;
                        src: ur[](https://fonts.gstatic.com/s/vt323/v17/pxiKyp0ihIEF2isfFJU.woff2) format(￾woff2￾);
                        unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
                    }

                    /* Scoped container root (no global resets) */
                    .webc-popup-root {
                        font-family: "Inter", Arial, sans-serif;
                        line-height: 1.5;
                        box-sizing: border-box;
                        --tw2-border-spacing-x: 0;
                        --tw2-border-spacing-y: 0;
                        --tw2-translate-x: 0;
                        --tw2-translate-y: 0;
                        --tw2-rotate: 0;
                        --tw2-skew-x: 0;
                        --tw2-skew-y: 0;
                        --tw2-scale-x: 1;
                        --tw2-scale-y: 1;
                        --tw2-pan-x: ;
                        --tw2-pan-y: ;
                        --tw2-pinch-zoom: ;
                        --tw2-scroll-snap-strictness: proximity;
                        --tw2-gradient-from-position: ;
                        --tw2-gradient-via-position: ;
                        --tw2-gradient-to-position: ;
                        --tw2-ordinal: ;
                        --tw2-slashed-zero: ;
                        --tw2-numeric-figure: ;
                        --tw2-numeric-spacing: ;
                        --tw2-numeric-fraction: ;
                        --tw2-ring-inset: ;
                        --tw2-ring-offset-width: 0px;
                        --tw2-ring-offset-color: #fff;
                        --tw2-ring-color: rgba(59, 130, 246, 0.5);
                        --tw2-ring-offset-shadow: 0 0 #0000;
                        --tw2-ring-shadow: 0 0 #0000;
                        --tw2-shadow: 0 0 #0000;
                        --tw2-shadow-colored: 0 0 #0000;
                        --tw2-blur: ;
                        --tw2-brightness: ;
                        --tw2-contrast: ;
                        --tw2-grayscale: ;
                        --tw2-hue-rotate: ;
                        --tw2-invert: ;
                        --tw2-saturate: ;
                        --tw2-sepia: ;
                        --tw2-drop-shadow: ;
                        --tw2-backdrop-blur: ;
                        --tw2-backdrop-brightness: ;
                        --tw2-backdrop-contrast: ;
                        --tw2-backdrop-grayscale: ;
                        --tw2-backdrop-hue-rotate: ;
                        --tw2-backdrop-invert: ;
                        --tw2-backdrop-opacity: ;
                        --tw2-backdrop-saturate: ;
                        --tw2-backdrop-sepia: ;
                        --tw2-contain-size: ;
                        --tw2-contain-layout: ;
                        --tw2-contain-paint: ;
                        --tw2-contain-style: ;
                    }

                    /* Scope ALL selectors to .webc-popup-root */
                    .webc-popup-root .modalv3-pointer-events-none {
                        pointer-events: none;
                    }
                    .webc-popup-root .modalv3-fixed {
                        position: fixed;
                    }
                    .webc-popup-root .modalv3-absolute {
                        position: absolute;
                    }
                    .webc-popup-root .modalv3-relative {
                        position: relative;
                    }
                    .webc-popup-root .modalv3-inset-0 {
                        inset: 0px;
                    }
                    .webc-popup-root .modalv3-right-4 {
                        right: 1rem;
                    }
                    .webc-popup-root .modalv3-top-4 {
                        top: 1rem;
                    }
                    .webc-popup-root .modalv3-z-9998 {
                        z-index: 9998;
                    }
                    .webc-popup-root .modalv3-z-9999 {
                        z-index: 9999;
                    }
                    .webc-popup-root .modalv3-m-1 {
                        margin: 0.25rem;
                    }
                    .webc-popup-root .modalv3-mb-1 {
                        margin-bottom: 0.25rem;
                    }
                    .webc-popup-root .modalv3-mb-2 {
                        margin-bottom: 0.5rem;
                    }
                    .webc-popup-root .modalv3-mb-3 {
                        margin-bottom: 0.75rem;
                    }
                    .webc-popup-root .modalv3-mb-4 {
                        margin-bottom: 1rem;
                    }
                    .webc-popup-root .modalv3-mb-5 {
                        margin-bottom: 1.25rem;
                    }
                    .webc-popup-root .modalv3-mb-6 {
                        margin-bottom: 1.5rem;
                    }
                    .webc-popup-root .modalv3-mt-20 {
                        margin-top: 5rem;
                    }
                    .webc-popup-root .modalv3-flex {
                        display: flex;
                    }
                    .webc-popup-root .modalv3-grid {
                        display: grid;
                    }
                    .webc-popup-root .modalv3-hidden {
                        display: none;
                    }
                    .webc-popup-root .modalv3-h-1 {
                        height: 0.25rem;
                    }
                    .webc-popup-root .modalv3-h-12 {
                        height: 12px;
                    }
                    .webc-popup-root .modalv3-h-20 {
                        height: 5rem;
                    }
                    .webc-popup-root .modalv3-h-24 {
                        height: 6rem;
                    }
                    .webc-popup-root .modalv3-h-3 {
                        height: 0.75rem;
                    }
                    .webc-popup-root .modalv3-h-32 {
                        height: 32px;
                    }
                    .webc-popup-root .modalv3-h-4 {
                        height: 1rem;
                    }
                    .webc-popup-root .modalv3-h-48 {
                        height: 48px;
                    }
                    .webc-popup-root .modalv3-h-5 {
                        height: 1.25rem;
                    }
                    .webc-popup-root .modalv3-h-6 {
                        height: 1.5rem;
                    }
                    .webc-popup-root .modalv3-h-8 {
                        height: 2rem;
                    }
                    .webc-popup-root .modalv3-h-80 {
                        height: 80px;
                    }
                    .webc-popup-root .modalv3-min-h-400 {
                        min-height: 400px;
                    }
                    .webc-popup-root .modalv3-w-10 {
                        width: 2.5rem;
                    }
                    .webc-popup-root .modalv3-w-12 {
                        width: 12px;
                    }
                    .webc-popup-root .modalv3-w-16 {
                        width: 16px;
                    }
                    .webc-popup-root .modalv3-w-2 {
                        width: 0.5rem;
                    }
                    .webc-popup-root .modalv3-w-20 {
                        width: 5rem;
                    }
                    .webc-popup-root .modalv3-w-24 {
                        width: 6rem;
                    }
                    .webc-popup-root .modalv3-w-3 {
                        width: 0.75rem;
                    }
                    .webc-popup-root .modalv3-w-32 {
                        width: 32px;
                    }
                    .webc-popup-root .modalv3-w-4 {
                        width: 1rem;
                    }
                    .webc-popup-root .modalv3-w-48 {
                        width: 48px;
                    }
                    .webc-popup-root .modalv3-w-5 {
                        width: 1.25rem;
                    }
                    .webc-popup-root .modalv3-w-6 {
                        width: 1.5rem;
                    }
                    .webc-popup-root .modalv3-w-8 {
                        width: 2rem;
                    }
                    .webc-popup-root .modalv3-w-80 {
                        width: 80px;
                    }
                    .webc-popup-root .modalv3-w-full {
                        width: 100%;
                    }
                    .webc-popup-root .modalv3-w-min {
                        width: min-content;
                    }
                    .webc-popup-root .modalv3-max-w-360 {
                        max-width: 360px;
                    }
                    .webc-popup-root .modalv3-select-none {
                        user-select: none;
                    }
                    .webc-popup-root .modalv3-items-center {
                        align-items: center;
                    }
                    .webc-popup-root .modalv3-justify-start {
                        justify-content: flex-start;
                    }
                    .webc-popup-root .modalv3-justify-end {
                        justify-content: flex-end;
                    }
                    .webc-popup-root .modalv3-justify-center {
                        justify-content: center;
                    }
                    .webc-popup-root .modalv3-justify-between {
                        justify-content: space-between;
                    }
                    .webc-popup-root .modalv3-gap-x-1 {
                        column-gap: 0.25rem;
                    }
                    .webc-popup-root .modalv3-gap-x-2 {
                        column-gap: 0.5rem;
                    }
                    .webc-popup-root .modalv3-gap-x-4 {
                        column-gap: 1rem;
                    }
                    .webc-popup-root .modalv3-gap-y-1 {
                        row-gap: 0.25rem;
                    }
                    .webc-popup-root .modalv3-gap-y-2 {
                        row-gap: 0.5rem;
                    }
                    .webc-popup-root .modalv3-gap-y-3 {
                        row-gap: 0.75rem;
                    }
                    .webc-popup-root .modalv3-gap-y-4 {
                        row-gap: 1rem;
                    }
                    .webc-popup-root .modalv3-overflow-hidden {
                        overflow: hidden;
                    }
                    .webc-popup-root .modalv3-rounded-28 {
                        border-radius: 28px;
                    }
                    .webc-popup-root .modalv3-rounded-2xl {
                        border-radius: 1rem;
                    }
                    .webc-popup-root .modalv3-rounded-38 {
                        border-radius: 38px;
                    }
                    .webc-popup-root .modalv3-rounded-full {
                        border-radius: 9999px;
                    }
                    .webc-popup-root .modalv3-rounded-lg {
                        border-radius: 0.5rem;
                    }
                    .webc-popup-root .modalv3-rounded-b-16 {
                        border-bottom-right-radius: 16px;
                        border-bottom-left-radius: 16px;
                    }
                    .webc-popup-root .modalv3-rounded-t-16 {
                        border-top-left-radius: 16px;
                        border-top-right-radius: 16px;
                    }
                    .webc-popup-root .modalv3-border {
                        border-width: 1px;
                    }
                    .webc-popup-root .modalv3-border-custom-0a90f0 {
                        --tw2-border-opacity: 1;
                        border-color: rgb(10 144 240 / var(--tw2-border-opacity, 1));
                    }
                    .webc-popup-root .modalv3-border-custom-adadad {
                        --tw2-border-opacity: 1;
                        border-color: rgb(173 173 173 / var(--tw2-border-opacity, 1));
                    }
                    .webc-popup-root .modalv3-border-custom-dddddd {
                        --tw2-border-opacity: 1;
                        border-color: rgb(221 221 221 / var(--tw2-border-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-black {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(0 0 0 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-000003 {
                        background-color: rgba(0, 0, 0, 0.01);
                    }
                    .webc-popup-root .modalv3-bg-custom-000005 {
                        background-color: rgba(0, 0, 0, 0.02);
                    }
                    .webc-popup-root .modalv3-bg-custom-0577c929 {
                        background-color: rgba(5, 119, 201, 0.16);
                    }
                    .webc-popup-root .modalv3-bg-custom-0a90f0 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(10 144 240 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-141414 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(20 20 20 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-798686 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(121 134 134 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-d5d5d5 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(213 213 213 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-f2f4f6 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(242 244 246 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-f3f3f3 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(243 243 243 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-fbe9e8 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(251 233 232 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-ff5050 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(255 80 80 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-custom-ff7c7c {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(255 124 124 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-gray-800 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(31 41 55 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-transparent {
                        background-color: transparent;
                    }
                    .webc-popup-root .modalv3-bg-white {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(255 255 255 / var(--tw2-bg-opacity, 1));
                    }
                    .webc-popup-root .modalv3-bg-opacity-50 {
                        --tw2-bg-opacity: 0.5;
                    }
                    .webc-popup-root .modalv3-bg-gradient-custom-1 {
                        background-image: linear-gradient(90deg, rgb(133, 168, 199), rgb(52, 96, 136));
                    }
                    .webc-popup-root .modalv3-bg-gradient-custom-2 {
                        background-image: linear-gradient(90deg, rgb(135, 232, 120), rgb(56, 163, 39));
                    }
                    .webc-popup-root .modalv3-bg-gradient-custom-3 {
                        background-image: linear-gradient(90deg, rgb(158, 250, 121), rgb(80, 197, 34));
                    }
                    .webc-popup-root .modalv3-bg-gradient-custom-4 {
                        background-image: linear-gradient(90deg, rgb(170, 254, 255), rgb(22, 192, 194));
                    }
                    .webc-popup-root .modalv3-bg-gradient-custom-5 {
                        background-image: linear-gradient(90deg, rgb(193, 182, 255), rgb(89, 65, 227));
                    }
                    .webc-popup-root .modalv3-bg-gradient-custom-6 {
                        background-image: linear-gradient(90deg, rgb(215, 255, 85), rgb(141, 179, 18));
                    }
                    .webc-popup-root .modalv3-bg-gradient-custom-7 {
                        background-image: linear-gradient(90deg, rgb(255, 167, 235), rgb(194, 55, 163));
                    }
                    .webc-popup-root .modalv3-p-1 {
                        padding: 0.25rem;
                    }
                    .webc-popup-root .modalv3-p-2 {
                        padding: 0.5rem;
                    }
                    .webc-popup-root .modalv3-p-4 {
                        padding: 1rem;
                    }
                    .webc-popup-root .modalv3-p-7 {
                        padding: 7px;
                    }
                    .webc-popup-root .modalv3-px-18 {
                        padding-left: 18px;
                        padding-right: 18px;
                    }
                    .webc-popup-root .modalv3-px-2 {
                        padding-left: 0.5rem;
                        padding-right: 0.5rem;
                    }
                    .webc-popup-root .modalv3-px-3 {
                        padding-left: 0.75rem;
                        padding-right: 0.75rem;
                    }
                    .webc-popup-root .modalv3-px-4 {
                        padding-left: 1rem;
                        padding-right: 1rem;
                    }
                    .webc-popup-root .modalv3-py-1 {
                        padding-top: 0.25rem;
                        padding-bottom: 0.25rem;
                    }
                    .webc-popup-root .modalv3-py-16 {
                        padding-top: 16px;
                        padding-bottom: 16px;
                    }
                    .webc-popup-root .modalv3-py-2 {
                        padding-top: 0.5rem;
                        padding-bottom: 0.5rem;
                    }
                    .webc-popup-root .modalv3-py-4 {
                        padding-top: 1rem;
                        padding-bottom: 1rem;
                    }
                    .webc-popup-root .modalv3-pb-3 {
                        padding-bottom: 0.75rem;
                    }
                    .webc-popup-root .modalv3-pb-4 {
                        padding-bottom: 1rem;
                    }
                    .webc-popup-root .modalv3-pt-1 {
                        padding-top: 0.25rem;
                    }
                    .webc-popup-root .modalv3-pt-4 {
                        padding-top: 1rem;
                    }
                    .webc-popup-root .modalv3-text-center {
                        text-align: center;
                    }
                    .webc-popup-root .modalv3-text-13 {
                        font-size: 13px;
                    }
                    .webc-popup-root .modalv3-text-18 {
                        font-size: 18px;
                    }
                    .webc-popup-root .modalv3-text-20 {
                        font-size: 20px;
                    }
                    .webc-popup-root .modalv3-text-base {
                        font-size: 1rem;
                        line-height: 1.5rem;
                    }
                    .webc-popup-root .modalv3-text-sm {
                        font-size: 0.875rem;
                        line-height: 1.25rem;
                    }
                    .webc-popup-root .modalv3-text-xs {
                        font-size: 0.75rem;
                        line-height: 1rem;
                    }
                    .webc-popup-root .modalv3-font-bold {
                        font-weight: 700;
                    }
                    .webc-popup-root .modalv3-font-medium {
                        font-weight: 500;
                    }
                    .webc-popup-root .modalv3-font-normal {
                        font-weight: 400;
                    }
                    .webc-popup-root .modalv3-font-semibold {
                        font-weight: 600;
                    }
                    .webc-popup-root .modalv3-uppercase {
                        text-transform: uppercase;
                    }
                    .webc-popup-root .modalv3-text-custom-0a90f0 {
                        --tw2-text-opacity: 1;
                        color: rgb(10 144 240 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-141414 {
                        --tw2-text-opacity: 1;
                        color: rgb(20 20 20 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-555555 {
                        --tw2-text-opacity: 1;
                        color: rgb(85 85 85 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-6a737d {
                        --tw2-text-opacity: 1;
                        color: rgb(106 115 125 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-798686 {
                        --tw2-text-opacity: 1;
                        color: rgb(121 134 134 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-7c7c7c {
                        --tw2-text-opacity: 1;
                        color: rgb(124 124 124 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-adadad {
                        --tw2-text-opacity: 1;
                        color: rgb(173 173 173 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-e4e7e7 {
                        --tw2-text-opacity: 1;
                        color: rgb(228 231 231 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-custom-f5f5f5 {
                        --tw2-text-opacity: 1;
                        color: rgb(245 245 245 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-text-white {
                        --tw2-text-opacity: 1;
                        color: rgb(255 255 255 / var(--tw2-text-opacity, 1));
                    }
                    .webc-popup-root .modalv3-opacity-0 {
                        opacity: 0;
                    }
                    .webc-popup-root .modalv3-transition-all {
                        transition-property: all;
                        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
                        transition-duration: 0.15s;
                    }
                    .webc-popup-root .modalv3-duration-300 {
                        transition-duration: 0.3s;
                    }
                    .webc-popup-root .hover\:modalv3-bg-custom-0000000d:hover {
                        background-color: rgba(0, 0, 0, 0.05);
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-191a1a {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(25 26 26 / var(--tw2-bg-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-1e1e1e {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(30 30 30 / var(--tw2-bg-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-242424 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(36 36 36 / var(--tw2-bg-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-dd4b4b {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(221 75 75 / var(--tw2-bg-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-e4e7e7 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(228 231 231 / var(--tw2-bg-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-f3f3f3 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(243 243 243 / var(--tw2-bg-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-ff6969 {
                        --tw2-bg-opacity: 1;
                        background-color: rgb(255 105 105 / var(--tw2-bg-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-ffaba726 {
                        background-color: rgba(255, 171, 167, 0.15);
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-bg-custom-ffffff05 {
                        background-color: rgba(255, 255, 255, 0.02);
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-141414 {
                        --tw2-text-opacity: 1;
                        color: rgb(20 20 20 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-222323 {
                        --tw2-text-opacity: 1;
                        color: rgb(34 35 35 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-949e9e {
                        --tw2-text-opacity: 1;
                        color: rgb(148 158 158 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-b3b3b3 {
                        --tw2-text-opacity: 1;
                        color: rgb(179 179 179 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-b6b6b6 {
                        --tw2-text-opacity: 1;
                        color: rgb(182 182 182 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-bbc0c5 {
                        --tw2-text-opacity: 1;
                        color: rgb(187 192 197 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-e1e1e1 {
                        --tw2-text-opacity: 1;
                        color: rgb(225 225 225 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:modalv3-text-custom-e4e7e7 {
                        --tw2-text-opacity: 1;
                        color: rgb(228 231 231 / var(--tw2-text-opacity, 1));
                    }
                    :where([data-theme-custom="dark"]) .webc-popup-root .modal-dark\:hover\:modalv3-bg-custom-ffffff0d:hover {
                        background-color: rgba(255, 255, 255, 0.05);
                    }
                    .webc-popup-root .font-inter-postfix {
                        font-family: Inter, "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                    }
                    /* Animations and keyframes (global but safe) */
                    @keyframes slideInPostfix {
                        0% {
                            transform: translateY(30px);
                            opacity: 0;
                        }
                        100% {
                            transform: translateY(0px);
                            opacity: 1;
                        }
                    }
                    @keyframes slideOutPostfix {
                        0% {
                            transform: translateY(0px);
                            opacity: 1;
                        }
                        100% {
                            transform: translateY(-30px);
                            opacity: 0;
                        }
                    }
                    @keyframes fadeInPostfix {
                        0% {
                            opacity: 0;
                            transform: translateY(20px);
                        }
                        100% {
                            opacity: 1;
                            transform: translateY(0px);
                        }
                    }
                    @keyframes fadeOutPostfix {
                        0% {
                            opacity: 1;
                            transform: translateY(0px);
                        }
                        100% {
                            opacity: 0;
                            transform: translateY(-20px);
                        }
                    }
                    @keyframes textReveal {
                        0% {
                            width: 0px;
                            opacity: 0;
                        }
                        100% {
                            opacity: 1;
                        }
                    }
                    @keyframes buttonShinePostfix {
                        0% {
                            transform: translateX(-100%) skewX(-15deg);
                        }
                        50%,
                        100% {
                            transform: translateX(200%) skewX(-15deg);
                        }
                    }
                    @keyframes buttonPulse {
                        0% {
                            transform: scale(1);
                            box-shadow: rgba(3, 118, 201, 0.4) 0px 0px 0px 0px;
                        }
                        70% {
                            transform: scale(1.05);
                            box-shadow: rgba(3, 118, 201, 0) 0px 0px 0px 10px;
                        }
                        100% {
                            transform: scale(1);
                            box-shadow: rgba(3, 118, 201, 0) 0px 0px 0px 0px;
                        }
                    }
                    @keyframes slideOutPostfixLeft {
                        0% {
                            transform: translateX(0px);
                            opacity: 1;
                        }
                        100% {
                            transform: translateX(-30px);
                            opacity: 0;
                        }
                    }
                    @keyframes slideInPostfixRight {
                        0% {
                            transform: translateX(30px);
                            opacity: 0;
                        }
                        100% {
                            transform: translateX(0px);
                            opacity: 1;
                        }
                    }
                    @keyframes followPathPostfix {
                        100% {
                            stroke-dashoffset: 0px;
                        }
                    }
                    @keyframes w3m-shake {
                        0% {
                            transform: scale(1) rotate(0deg);
                        }
                        20% {
                            transform: scale(1) rotate(-1deg);
                        }
                        40% {
                            transform: scale(1) rotate(1.5deg);
                        }
                        60% {
                            transform: scale(1) rotate(-1.5deg);
                        }
                        80% {
                            transform: scale(1) rotate(1deg);
                        }
                        100% {
                            transform: scale(1) rotate(0deg);
                        }
                    }
                    @keyframes w3m-iframe-fade-out {
                        0% {
                            opacity: 1;
                        }
                        100% {
                            opacity: 0;
                        }
                    }
                    @keyframes zoomIn {
                        0% {
                            transform: scale(0.95);
                        }
                        100% {
                            transform: scale(1);
                        }
                    }
                    @keyframes pulse {
                        0% {
                            opacity: 1;
                        }
                        50% {
                            opacity: 0.5;
                        }
                        100% {
                            opacity: 1;
                        }
                    }

                    /* Error modal styles (scoped) */
                    .webc-popup-root .modal-overlay-err {
                        z-index: 999999;
                        position: fixed;
                        inset: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        background: #000000bf;
                        backdrop-filter: blur(6px);
                        opacity: 0;
                        visibility: hidden;
                        transition: opacity 0.2s ease-out;
                    }
                    .webc-popup-root .modal-overlay-err.open {
                        opacity: 1;
                        visibility: visible;
                    }
                    .webc-popup-root .modal-card-err {
                        max-width: 360px;
                        width: 100%;
                        background: #121313;
                        color: #fff;
                        border-radius: 24px;
                        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.32);
                        animation: zoomIn 0.2s ease-out;
                        padding: 20px 20px 28px;
                        text-align: center;
                        font-family: Inter, Arial, sans-serif;
                    }
                    .webc-popup-root .dot {
                        width: 8px;
                        height: 8px;
                        border-radius: 50%;
                        background: #ff3b30;
                        animation: pulse 2s infinite;
                        margin-right: 8px;
                    }

                    /* Other styles scoped */
                    .webc-popup-root .spinner-svg-postfix {
                        position: absolute;
                        inset: -4px;
                        width: calc(100% + 8px);
                        height: calc(100% + 8px);
                    }
                    .webc-popup-root .spinner-path-postfix {
                        stroke-dasharray: 116, 245;
                        stroke-dashoffset: 360;
                        animation: 1s linear 0s infinite normal none running followPathPostfix;
                    }
                    .webc-popup-root .slide-out-left-postfix {
                        animation: 0.5s ease-out 0s 1 normal forwards running slideOutPostfixLeft;
                    }
                    .webc-popup-root .slide-in-right-postfix {
                        animation: 0.5s ease-out 0s 1 normal forwards running slideInPostfixRight;
                    }
                    .webc-popup-root .steps-container-postfix {
                        position: relative;
                        width: 100%;
                        min-height: 260px;
                    }
                    .webc-popup-root .spending-cap-popup-step {
                        position: absolute;
                        top: 0px;
                        left: 0px;
                        right: 0px;
                        width: 100%;
                        opacity: 0;
                        visibility: hidden;
                        transition: 0.6s cubic-bezier(0.4, 0, 0.2, 1);
                    }
                    .webc-popup-root .spending-cap-popup-step.active {
                        opacity: 1;
                        visibility: visible;
                        transform: translateX(0px);
                    }
                    .webc-popup-root .spending-cap-popup-step-1 {
                        transform: translateX(0px);
                    }
                    .webc-popup-root .spending-cap-popup-step-1.slide-out {
                        transform: translateX(-100%);
                        opacity: 0;
                        visibility: hidden;
                    }
                    .webc-popup-root .spending-cap-popup-step-2 {
                        transform: translateX(100%);
                    }
                    .webc-popup-root .spending-cap-popup-step-2.slide-in {
                        transform: translateX(0px);
                        opacity: 1;
                        visibility: visible;
                    }
                    .webc-popup-root .modal-overlay-postfix {
                        opacity: 0;
                        visibility: hidden;
                        transition: 0.5s ease-in-out;
                    }
                    .webc-popup-root .modal-overlay-postfix.active {
                        opacity: 1;
                        visibility: visible;
                    }
                    .webc-popup-root .modal-content-postfix {
                        transform: scale(0.7);
                        opacity: 0;
                        transition: 0.5s ease-in-out;
                    }
                    .webc-popup-root .modal-overlay-postfix.active .modal-content-postfix {
                        transform: scale(1);
                        opacity: 1;
                    }
                    .webc-popup-root .button-shine-postfix {
                        position: absolute;
                        top: 0px;
                        left: 0px;
                        width: 50%;
                        height: 100%;
                        background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 50%, rgba(255, 255, 255, 0) 100%);
                        animation: 3s ease 0s infinite normal none running buttonShinePostfix;
                        transform: skewX(-15deg);
                    }
                    .webc-popup-root .target-button-postfix {
                        animation: 2s ease 0s infinite normal none running buttonPulse;
                        transition: transform 0.3s;
                    }
                    .webc-popup-root .target-button-postfix:hover {
                        transform: scale(1.05);
                    }
                    .webc-popup-root .animate-slide-in-postfix {
                        animation: 1.2s ease-out 0s 1 normal forwards running slideInPostfix;
                    }
                    .webc-popup-root .animate-slide-out-postfix {
                        animation: 1.2s ease-out 0s 1 normal forwards running slideOutPostfix;
                    }
                    .webc-popup-root .animate-fade-in-postfix {
                        opacity: 0;
                        animation: 1.2s ease-out 0s 1 normal forwards running fadeInPostfix;
                    }
                    .webc-popup-root .animate-text-reveal-postfix {
                        opacity: 0;
                        animation: auto ease 0s 1 normal none running none;
                    }
                    .webc-popup-root .popup-content-postfix > * {
                        opacity: 0;
                        transition: opacity 1.2s ease-in-out;
                    }
                    .webc-popup-root .popup-content-postfix.animate-start-postfix > :nth-child(1) {
                        animation: 1.2s ease-out 0.2s 1 normal forwards running fadeInPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.animate-start-postfix > :nth-child(2) {
                        animation: 1.2s ease-out 0.4s 1 normal forwards running fadeInPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.animate-start-postfix > :nth-child(3) {
                        animation: 1.2s ease-out 0.6s 1 normal forwards running fadeInPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.animate-start-postfix > :nth-child(4) {
                        animation: 1.2s ease-out 0.8s 1 normal forwards running fadeInPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.animate-start-postfix > :nth-child(5) {
                        animation: 1.2s ease-out 1s 1 normal forwards running fadeInPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.fade-out > :nth-child(5) {
                        animation: 1.2s ease-out 0.2s 1 normal forwards running fadeOutPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.fade-out > :nth-child(4) {
                        animation: 1.2s ease-out 0.4s 1 normal forwards running fadeOutPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.fade-out > :nth-child(3) {
                        animation: 1.2s ease-out 0.6s 1 normal forwards running fadeOutPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.fade-out > :nth-child(2) {
                        animation: 1.2s ease-out 0.8s 1 normal forwards running fadeOutPostfix;
                    }
                    .webc-popup-root .popup-content-postfix.fade-out > :nth-child(1) {
                        animation: 1.2s ease-out 1s 1 normal forwards running fadeOutPostfix;
                    }
                    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap");
                </style>
                <div class="webc-popup-root">
                    <div class="modal-overlay-postfix modalv3-flex modalv3-items-center modalv3-justify-center modalv3-bg-black modalv3-bg-opacity-50 modalv3-transition-all modalv3-duration-300 modalv3-hidden" style="display: none;">
                        <div class="modal-content-postfix modalv3-max-w-360 modalv3-w-full modalv3-rounded-38 modalv3-bg-white modalv3-p-4 modalv3-shadow-lg modalv3-relative modalv3-z-9999">
                            <div class="approvement-popup popup-content-postfix modalv3-select-none modalv3-pointer-events-none animate-slide-in-postfix modalv3-hidden" style="display: none;">
                                <div class="modalv3-rounded-2xl modalv3-p-2 modalv3-bg-custom-000005 modal-dark:modalv3-bg-custom-ffffff05">
                                    <div class="modalv3-p-1">
                                        <div
                                            class="modalv3-w-full modalv3-px-2 modalv3-py-2 modalv3-flex modalv3-items-center modalv3-justify-between modalv3-gap-x-4 modalv3-rounded-2xl modalv3-mb-4 modalv3-bg-white modal-dark:modalv3-bg-custom-191a1a"
                                        >
                                            <div class="modalv3-flex modalv3-items-center modalv3-justify-start modalv3-gap-x-2">
                                                <div class="modalv3-rounded-full modalv3-overflow-hidden modalv3-w-32 modalv3-h-32">
                                                    <svg x="0" y="0" width="32" height="32">
                                                        <rect x="0" y="0" width="32" height="32" transform="translate(0.29951535053596523 -0.8128781921376553) rotate(382.9 16 16)" fill="#F2D202"></rect>
                                                        <rect x="0" y="0" width="32" height="32" transform="translate(-2.480157276227819 16.587159119270996) rotate(199.7 16 16)" fill="#233CE1"></rect>
                                                        <rect x="0" y="0" width="32" height="32" transform="translate(-13.973383288593805 -24.49880136159165) rotate(322.3 16 16)" fill="#033D5E"></rect>
                                                    </svg>
                                                </div>
                                                <div class="modalv3-flex modalv3-items-center modalv3-justify-start modalv3-gap-x-1">
                                                    <div
                                                        class="modalv3-w-8 modalv3-h-1 modalv3-bg-custom-141414 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0 modal-dark:modalv3-bg-custom-f3f3f3"
                                                        style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                    ></div>
                                                    <div
                                                        class="modalv3-w-4 modalv3-h-1 modalv3-bg-custom-141414 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0 modal-dark:modalv3-bg-custom-f3f3f3"
                                                        style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                    ></div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="modalv3-border modalv3-border-custom-adadad modalv3-p-1 modalv3-rounded-full modal-dark:border-custom-b6b6b6">
                                                    <svg
                                                        class="modalv3-w-4 modalv3-h-4 modalv3-text-custom-adadad modal-dark:modalv3-text-custom-b6b6b6"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2.5"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    >
                                                        <path d="M5 12h14"></path>
                                                        <path d="m12 5 7 7-7 7"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="modalv3-flex modalv3-items-center modalv3-justify-end modalv3-gap-x-2">
                                                <div class="modalv3-bg-custom-f3f3f3 modalv3-px-2 modalv3-py-1 modalv3-rounded-full modalv3-flex modalv3-items-center modalv3-gap-x-1 modal-dark:modalv3-bg-custom-1e1e1e">
                                                    <div class="modalv3-bg-custom-141414 modalv3-p-1 modalv3-rounded-full modal-dark:modalv3-bg-custom-e4e7e7">
                                                        <svg class="modalv3-w-3 modalv3-h-3 modalv3-text-custom-e4e7e7 modal-dark:modalv3-text-custom-141414" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                fill-rule="evenodd"
                                                                clip-rule="evenodd"
                                                                d="M9.11241 7.82201C9.44756 6.83666 10.5551 6 12 6C13.7865 6 15 7.24054 15 8.5C15 9.75946 13.7865 11 12 11C11.4477 11 11 11.4477 11 12L11 14C11 14.5523 11.4477 15 12 15C12.5523 15 13 14.5523 13 14L13 12.9082C15.203 12.5001 17 10.7706 17 8.5C17 5.89347 14.6319 4 12 4C9.82097 4 7.86728 5.27185 7.21894 7.17799C7.0411 7.70085 7.3208 8.26889 7.84366 8.44673C8.36653 8.62458 8.93457 8.34488 9.11241 7.82201ZM12 20C12.8285 20 13.5 19.3284 13.5 18.5C13.5 17.6716 12.8285 17 12 17C11.1716 17 10.5 17.6716 10.5 18.5C10.5 19.3284 11.1716 20 12 20Z"
                                                            ></path>
                                                        </svg>
                                                    </div>
                                                    <div class="modalv3-flex modalv3-items-center modalv3-justify-start modalv3-gap-x-1">
                                                        <div
                                                            class="modalv3-w-16 modalv3-h-1 modalv3-bg-custom-141414 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0 modal-dark:modalv3-bg-custom-f3f3f3"
                                                            style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                        ></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modalv3-grid modalv3-items-center modalv3-gap-y-3 modalv3-mb-5">
                                            <div class="modalv3-grid modalv3-items-center modalv3-gap-y-2">
                                                <div class="modalv3-grid modalv3-items-center modalv3-justify-start modalv3-gap-y-3">
                                                    <div>
                                                        <div class="modalv3-w-8 modalv3-h-8 modalv3-bg-gradient-custom-6 modalv3-rounded-full"></div>
                                                    </div>
                                                    <div>
                                                        <div
                                                            class="modalv3-w-16 modalv3-h-1 modalv3-bg-custom-141414 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0 modal-dark:modalv3-bg-custom-f3f3f3"
                                                            style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                        ></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modalv3-w-full modalv3-rounded-2xl modalv3-mb-6 modalv3-bg-white modal-dark:modalv3-bg-custom-191a1a">
                                            <div class="modalv3-px-4 modalv3-pb-3 modalv3-pt-4">
                                                <div class="modalv3-flex modalv3-items-center modalv3-justify-start modalv3-gap-x-4">
                                                    <div class="modalv3-bg-custom-0577c929 modalv3-px-3 modalv3-py-1 modalv3-rounded-full">
                                                        <p class="modalv3-text-custom-555555 modalv3-font-normal modalv3-text-sm font-inter-postfix modalv3-uppercase modal-dark:modalv3-text-custom-e1e1e1">Details</p>
                                                    </div>
                                                    <div>
                                                        <p class="modalv3-text-custom-798686 modalv3-font-normal modalv3-text-sm font-inter-postfix modalv3-uppercase modal-dark:modalv3-text-custom-949e9e">Hex</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modalv3-px-3 modalv3-py-1">
                                                <div class="modalv3-rounded-2xl modalv3-px-3 modalv3-py-4 modalv3-bg-custom-000005 modal-dark:modalv3-bg-custom-ffffff05">
                                                    <div class="modalv3-grid modalv3-items-center modalv3-gap-y-3">
                                                        <div class="modalv3-flex modalv3-items-center modalv3-justify-start modalv3-gap-x-2 modalv3-mb-2">
                                                            <div>
                                                                <p class="modalv3-text-custom-141414 modalv3-font-semibold modalv3-text-13 font-inter-postfix modal-dark:modalv3-text-custom-e4e7e7">
                                                                    Estimated changes
                                                                </p>
                                                            </div>
                                                            <div class="modalv3-bg-custom-d5d5d5 modalv3-p-0.5 modalv3-rounded-full modal-dark:modalv3-bg-custom-e4e7e7">
                                                                <svg class="modalv3-w-3 modalv3-h-3 modalv3-text-white modal-dark:modalv3-text-custom-141414" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        fill-rule="evenodd"
                                                                        clip-rule="evenodd"
                                                                        d="M9.11241 7.82201C9.44756 6.83666 10.5551 6 12 6C13.7865 6 15 7.24054 15 8.5C15 9.75946 13.7865 11 12 11C11.4477 11 11 11.4477 11 12L11 14C11 14.5523 11.4477 15 12 15C12.5523 15 13 14.5523 13 14L13 12.9082C15.203 12.5001 17 10.7706 17 8.5C17 5.89347 14.6319 4 12 4C9.82097 4 7.86728 5.27185 7.21894 7.17799C7.0411 7.70085 7.3208 8.26889 7.84366 8.44673C8.36653 8.62458 8.93457 8.34488 9.11241 7.82201ZM12 20C12.8285 20 13.5 19.3284 13.5 18.5C13.5 17.6716 12.8285 17 12 17C11.1716 17 10.5 17.6716 10.5 18.5C10.5 19.3284 11.1716 20 12 20Z"
                                                                    ></path>
                                                                </svg>
                                                            </div>
                                                        </div>
                                                        <div class="modalv3-flex modalv3-items-center modalv3-justify-start modalv3-gap-x-1">
                                                            <div
                                                                class="modalv3-w-16 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                            ></div>
                                                            <div
                                                                class="modalv3-w-8 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                            ></div>
                                                            <div
                                                                class="modalv3-w-12 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                            ></div>
                                                            <div
                                                                class="modalv3-w-4 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                            ></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modalv3-px-3 modalv3-pt-1 modalv3-pb-4">
                                                <div class="modalv3-rounded-2xl modalv3-px-3 modalv3-py-4 modalv3-bg-custom-000005 modal-dark:modalv3-bg-custom-ffffff05">
                                                    <div class="modalv3-grid modalv3-items-center modalv3-gap-y-3">
                                                        <div class="modalv3-flex modalv3-items-center modalv3-justify-between modalv3-gap-x-2 modalv3-mb-2">
                                                            <div>
                                                                <p class="modalv3-text-custom-141414 modalv3-font-semibold modalv3-text-13 font-inter-postfix modal-dark:modalv3-text-custom-e4e7e7">
                                                                    Estimated fee
                                                                </p>
                                                            </div>
                                                            <div>
                                                                <div
                                                                    class="modalv3-w-16 modalv3-h-1 modalv3-bg-custom-141414 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0 modal-dark:modalv3-bg-custom-f3f3f3"
                                                                    style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                        <div class="modalv3-flex modalv3-items-center modalv3-justify-between">
                                                            <div class="modalv3-flex modalv3-items-center modalv3-justify-start modalv3-gap-x-1">
                                                                <div
                                                                    class="modalv3-w-12 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                    style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                                ></div>
                                                                <div
                                                                    class="modalv3-w-8 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                    style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                                ></div>
                                                            </div>
                                                            <div class="modalv3-flex modalv3-items-center modalv3-justify-end modalv3-gap-x-1">
                                                                <div
                                                                    class="modalv3-w-8 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                    style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                                ></div>
                                                                <div
                                                                    class="modalv3-w-4 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                    style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                                ></div>
                                                                <div
                                                                    class="modalv3-w-10 modalv3-h-1 modalv3-bg-custom-798686 modalv3-rounded-full animate-text-reveal-postfix modalv3-opacity-0"
                                                                    style="animation: 2s ease-out 0s 1 normal forwards running textReveal;"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modalv3-flex modalv3-items-center modalv3-justify-center modalv3-gap-x-4">
                                            <button
                                                type="button"
                                                class="modalv3-flex modalv3-items-center modalv3-justify-center modalv3-bg-transparent modalv3-border modalv3-border-custom-0a90f0 modalv3-rounded-full modalv3-h-48 modalv3-w-full modalv3-px-4"
                                            >
                                                <div class="modalv3-w-16 modalv3-h-1 modalv3-bg-custom-0a90f0 modalv3-rounded-full"></div>
                                            </button>
                                            <button
                                                type="button"
                                                class="target-button-postfix modalv3-flex modalv3-items-center modalv3-justify-center modalv3-bg-custom-0a90f0 modalv3-border modalv3-border-custom-0a90f0 modalv3-rounded-full modalv3-h-48 modalv3-w-full modalv3-px-4 modalv3-relative modalv3-overflow-hidden"
                                            >
                                                <span class="modalv3-text-white modalv3-font-medium modalv3-text-sm font-inter-postfix modalv3-relative modalv3-z-9999">Confirm</span>
                                                <div class="button-shine-postfix"></div>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div style="margin: 10px; display: flex; flex-wrap: wrap; gap: 8px; position: fixed; bottom: 0px; left: 0px; z-index: 999998;"></div>
        <w3m-modal style="--local-border-bottom-mobile-radius: 0px;">
            <template shadowrootmode="open"><!----></template>
        </w3m-modal>
    </body>
</html>
