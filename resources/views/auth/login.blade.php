<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IT Admin Portal - Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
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
                        "on-surface-variant": "#42474d"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sm": "12px",
                        "base": "4px",
                        "xs": "8px",
                        "md": "16px",
                        "xxl": "48px",
                        "lg": "24px",
                        "xl": "32px",
                        "container-max": "480px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-xl-mobile": ["Inter"],
                        "headline-xl": ["Inter"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "500" }],
                        "headline-lg": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-xl-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "600" }],
                        "headline-xl": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }]
                    }
                },
            },
        }
    </script>
<style>
        .shadow-level-1 {
            box-shadow: 0 10px 30px rgba(53, 88, 114, 0.05);
        }
    </style>
</head>
<body class="bg-background text-on-surface min-h-screen flex items-center justify-center font-body-md p-md">
<main class="w-full max-w-[480px]">
<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-surface-variant p-xxl md:p-xl flex flex-col gap-lg">
<div class="text-center flex flex-col items-center gap-sm">
<img alt="IT Management System Logo" class="w-[40px] h-[40px] rounded-lg" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAABQCAYAAACOEfKtAAAGEUlEQVR4AeyZf0yUZRzAv8/LLwEPImpRm27MAHULI0DWWhtdmzpXUCZCyFZtyT/NJZdLszmvVXPmhJzrj2BOm1QgVkBtmZX9Uy4VsMjpWDqNfqFhBXQIx909fb8vHHHxvvfc3XsvP+6ed/e99+H76/k+n/d97+W7R4EgjoIKWwnKEZQulN7C8prhwgobn89SUF7jQPkJpRPXdKRwQ82jQSABIcB7Kren5VfY9uIEQwygDaUKJQ9lETCWGMxkc9GXMZaEshjlPlxTFSisvaDc9jetmdYuqlkX4PIye3x+uc22wOO8jE5bcYKFomSRYmcMUmnNtPaCipoaYqG3NvSbbsopedGSHDPwqcJgH1rTUKL1k8aA1SYpA0eJiRaEaQBXltuyLYljZwGYFeShEmCMlVqSXGcKyp7PURVTvnwArnz8uXTO+CcYMM1xSkxUDhnAUqbEtOc/+cJtUwFMAiwutsfyhPiPAVgWyEObAINs5vG0FiMrmDgmATruGNgKwO4HefglgE/nA+Osxt1UgOO3JdsxrpLfQgIMXsor23w7+akAmYe/BgwspJASCAGWEqPEvUqeStHGzSk4eAZFfoIiwJ8mdoprLN7KGMQHFSudgTGWQOwUxviaKOMRtuUSOwUYvzdsGaMtEbJTAFgGyCNEAixDAc4lwBDxETv8DWQJocZHexy9SPARjnYMxtYvARrjBxKgBGiQgMFweQdKgAYJGAyXd6AEaJCAwXDT7sCU5EQofagINq1fHQYJPQfVQLUY5KQbbgrA9FQLNO/bBi9Xb4BNT6yaVaEaqJZbU83Z1jYFoLUoFwii7mWbYQPVYi1aYcqspgA0pVKDSXFb0mAG7XBTAH7ddQFcbrf2jLOgpVqoJjOmNgXg7/1/wbotu+H1+qPQ8MGJWRWqgWqhmuYNQCq0DyG2fXUaGo59NqtCNVAtVJMZYsodaEahczWnBGjwykiAEqBBAgbD5R04VwFS/0l9qOyFQ7hC1Do1y144BHITIVbZC0+QiKCT7IUNXEzZCxvop2UvbLCXlr2wgUd3JkLlP9IGKUckwKzcfFi1/imo2rJLFRqTziArzfCIArgwNQ3WVlaDtbQSMpflQrIlRRUak45s5KNJIkRlRAF8+LGNsGhJji4KslnRR9chBINpAMPVC1M/TblEa8teUQgZizNFbnAn+pCv0DFAB1MAhrMXDnRfd8nyvACXDBCMryipD0CRc6D2cPfCdEGsgn3d9Iy7Ai0PgvEVJTUFoGjSUOxm9bKh1DI1xhSAtAdL/efUiYyMKRfl9JfjRt9v/sw+tmB8fQI1/jAFIO3BrgvTvnCgvezFrlMay9NWBeOrneE/rSkAKT3txVIfanRfmHJQLsrpT672nIfeSz3+XFTbFfQjX/WPMHyZBjAMtQWd4tTnreByuXTjnM5R+Ob4h7r2UAwRBXCg/zoc3L0NTra9B1cudoNjaFAVGpPu0J4d4BgcgHAeEQXQC+bH7k44cewdaHzzFVVoTDqvPZzniAQYTkCiXBKgiJDALgEKAInMEqCIkMAe9QAFfIRmhXM+KvSSDpoEiJ0CjPVpWqVSTADZKQBcAhSj0vHgfQpw9p2OVapFBJAd/gay4yI/adcmwBTeqsTGOU/Sj6G2i9TqEeAcnB6L40vl9LsHBgHYYZBHsAQOddbXj+FLBGBEce/C6BEU+QmMwIjbM7aTXFWA59/ffw04f5sUUsQEOMD+cy0H/iBPFSANBm/G7eTAu2ksxQ8BDt/2L0ixez0mAfa0vzE05oa1APwXr1GefQngy/YSc44+cvWwffLnbhIguX7fUverZxwivlhII8VLAB/bfg6xa8589NYNr47OPgBJ0dlS94PDDZkYEPg2FwXOnMz4TJzzL4bdPKezee/l/08+DSA5XGip+7NjacqDHPiz+EhfI12UynVcd3XHstTVxATH0z6aAFUvu93T0VR3cHA4LosD7MGr8I+qj4Iv/Cd5gNY8OBx799mm2gaw2z16y9YHOBFBL5eOptrtHc11FvDwEg7QiDC7UHpRhifc5u+J85u4pp9RzqE0opR2NNfeQmumtYsW9i8AAAD//4kO3JsAAAAGSURBVAMAIDQwiucZ1dEAAAAASUVORK5CYII="/>
<div>
<h1 class="font-headline-xl text-headline-xl text-on-surface mb-xs">Welcome Back</h1>
<p class="font-body-md text-body-md text-on-surface-variant">Login to access your IT management dashboard</p>
</div>
</div>
<form class="flex flex-col gap-md" onsubmit="event.preventDefault();">
<div class="flex flex-col gap-xs relative">
<label class="font-label-md text-label-md text-on-surface sr-only" for="email">Email</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-sm text-primary-container text-[20px] pointer-events-none">mail</span>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring focus:ring-secondary-fixed-dim/30 focus:outline-none transition-all duration-200" id="email" name="email" placeholder="Email Address" required="" type="email"/>
</div>
</div>
<div class="flex flex-col gap-xs relative">
<label class="font-label-md text-label-md text-on-surface sr-only" for="password">Password</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-sm text-primary-container text-[20px] pointer-events-none">lock</span>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring focus:ring-secondary-fixed-dim/30 focus:outline-none transition-all duration-200" id="password" name="password" placeholder="Password" required="" type="password"/>
</div>
</div>
<div class="flex items-center justify-between mt-xs">
<div class="flex items-center gap-xs">
<input class="w-sm h-sm rounded-DEFAULT border-outline-variant text-primary-container focus:ring-secondary-fixed-dim/30 transition-all duration-200 cursor-pointer" id="remember" name="remember" type="checkbox"/>
<label class="font-body-md text-body-md text-on-surface-variant cursor-pointer" for="remember">Remember me</label>
</div>
<a class="font-label-md text-label-md text-secondary hover:text-primary transition-colors duration-200" href="#">Forgot password?</a>
</div>
<button class="mt-xs w-full h-[48px] bg-primary-container text-on-primary rounded-lg font-headline-md text-headline-md hover:bg-secondary transition-colors duration-200 active:opacity-80 flex items-center justify-center gap-xs" type="submit">
                    Login
                </button>
</form>
<div class="text-center mt-xs">
<p class="font-body-md text-body-md text-on-surface-variant">
                    Don't have an account? <a class="text-secondary hover:text-primary transition-colors duration-200 font-label-md text-label-md" href="{{route('register')}}">Sign up</a>
</p>
</div>
</div>
<footer class="mt-xl text-center w-full">
<p class="font-label-md text-label-md text-on-surface-variant">© 2024 IT Management Systems. All rights reserved.</p>
<div class="flex justify-center gap-md mt-sm">
<a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-all duration-200" href="#">Privacy Policy</a>
<a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-all duration-200" href="#">Terms of Service</a>
<a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-all duration-200" href="#">Security Compliance</a>
</div>
</footer>
</main>
</body></html>