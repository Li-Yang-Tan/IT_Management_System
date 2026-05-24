<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'IT Management System')</title>

    <!-- Tailwind Config (your full design system) -->
    <script>
        tailwind.config = {
            darkMode: "class",

            theme: {
                extend: {

                    colors: {
                        "primary-fixed-dim": "#a7cbe9",
                        "inverse-surface": "#2f312c",
                        "surface-variant": "#e2e3db",
                        "surface-dim": "#d9dbd3",
                        "inverse-on-surface": "#f0f1e9",
                        "on-primary": "#ffffff",
                        "outline": "#72787d",
                        "inverse-primary": "#a7cbe9",
                        "on-secondary": "#ffffff",
                        "surface": "#f9faf2",
                        "surface-tint": "#3f627c",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed-dim": "#94cdf7",
                        "surface-container-high": "#e8e9e1",
                        "on-secondary-container": "#2b5e7f",
                        "on-secondary-fixed-variant": "#124b6b",
                        "primary": "#1c415a",
                        "on-background": "#1a1c18",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a",
                        "surface-bright": "#f9faf2",
                        "on-tertiary-fixed": "#001e2f",
                        "on-secondary-fixed": "#001e2f",
                        "secondary": "#316384",
                        "secondary-fixed-dim": "#9cccf2",
                        "primary-container": "#355872",
                        "on-tertiary-container": "#97d0fa",
                        "on-primary-fixed-variant": "#264a63",
                        "surface-container": "#edefe7",
                        "error": "#ba1a1a",
                        "on-primary-fixed": "#001e30",
                        "tertiary-fixed": "#c8e6ff",
                        "background": "#f9faf2",
                        "outline-variant": "#c2c7cd",
                        "primary-fixed": "#cae6ff",
                        "secondary-fixed": "#c9e6ff",
                        "on-surface": "#1a1c18",
                        "surface-container-low": "#f3f4ec",
                        "tertiary-container": "#165a7e",
                        "surface-container-lowest": "#ffffff",
                        "secondary-container": "#a7d7fd",
                        "on-tertiary-fixed-variant": "#004c6e",
                        "on-primary-container": "#aacdec",
                        "surface-container-highest": "#e2e3db",
                        "tertiary": "#004260",
                        "error-container": "#ffdad6",
                        "on-surface-variant": "#42474d",
                        "neutral": "#6b7280",
                        "neutral-foreground": "#111827",
                        "primary-hover": "#17384d",
                        "secondary-hover": "#2a5673",
                        "error-hover": "#9b1515",
                    },

                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },

                    spacing: {
                        "sm": "12px",
                        "base": "4px",
                        "xs": "8px",
                        "md": "16px",
                        "xxl": "48px",
                        "lg": "24px",
                        "xl": "32px",
                        "container-max": "480px"
                    },

                    fontFamily: {
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-xl-mobile": ["Inter"],
                        "headline-xl": ["Inter"],
                        "body-lg": ["Inter"]
                    },

                    fontSize: {
                        "headline-md": ["20px", {
                            lineHeight: "28px",
                            fontWeight: "500"
                        }],

                        "headline-lg": ["24px", {
                            lineHeight: "32px",
                            letterSpacing: "-0.01em",
                            fontWeight: "600"
                        }],

                        "label-md": ["12px", {
                            lineHeight: "16px",
                            letterSpacing: "0.02em",
                            fontWeight: "500"
                        }],

                        "body-md": ["14px", {
                            lineHeight: "20px",
                            fontWeight: "400"
                        }],

                        "headline-xl-mobile": ["28px", {
                            lineHeight: "36px",
                            fontWeight: "600"
                        }],

                        "headline-xl": ["32px", {
                            lineHeight: "40px",
                            letterSpacing: "-0.02em",
                            fontWeight: "600"
                        }],

                        "body-lg": ["16px", {
                            lineHeight: "24px",
                            fontWeight: "400"
                        }]
                    }

                }
            }
        }
    </script>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

</head>

<body class="bg-background text-on-surface font-body-md">

    @yield('content')

</body>

</html>