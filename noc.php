<?php
require_once __DIR__ . '/config.php';
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
if ($_SESSION['user']['role'] !== 'noc') {
    $targets = ['noc'=>'noc.php','teknisi'=>'teknisi.php','pelanggan'=>'pelanggan.php'];
    header('Location: ' . ($targets[$_SESSION['user']['role']] ?? 'login.php')); exit;
}
?>
<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard NOC (Glossy) — Permana Net</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'permana-blue': '#005A8D',
        'permana-teal': '#00B4BD',
        'success': '#136C38',
        'on-success': '#FFFFFF',
        'success-container': '#D3F4DC',
        'on-success-container': '#0B4622',
        'warning': '#8C4A00',
        'on-warning': '#FFFFFF',
        'warning-container': '#FFE4C4',
        'on-warning-container': '#592D00',
        'light-primary': '#004269',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#005A8D',
        'light-on-primary-container': '#E8F2FF',
        'light-secondary': '#00696F',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#C2FBFF',
        'light-on-secondary-container': '#00373A',
        'light-tertiary': '#613200',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#FFEDE2',
        'light-on-tertiary-container': '#4D2600',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#690005',
        'light-background': '#F8F9FE',
        'light-on-background': '#191C1F',
        'light-surface': '#F8F9FE',
        'light-surface-dim': '#D8DADF',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F2F3F8',
        'light-surface-container': '#ECEEF2',
        'light-surface-container-high': '#E7E8ED',
        'light-surface-container-highest': '#E1E2E7',
        'light-on-surface': '#191C1F',
        'light-surface-variant': '#DDE3ED',
        'light-on-surface-variant': '#41474F',
        'light-outline': '#717880',
        'light-outline-variant': '#C1C7D0',
        'light-inverse-surface': '#2E3134',
        'light-inverse-on-surface': '#EFF1F5',
        'light-inverse-primary': '#96CCFF',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '24px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Schibsted Grotesk"', 'sans-serif'],
        'headline': ['"Schibsted Grotesk"', 'sans-serif'],
        'title': ['"Lato"', 'sans-serif'],
        'body': ['"Lato"', 'sans-serif'],
        'label': ['"Lato"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '-0.15px', fontWeight: '600' }],
        'title-lg': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '700' }],
        'body-lg': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '700' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '700' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '700' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'press-feedback': '90ms',
        'state-change': '150ms',
        'surface-enter': '240ms',
        'surface-exit': '160ms',
      },
      transitionDelay: {
        'press-feedback': '0ms',
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'press-feedback': 'cubic-bezier(0.2, 0, 0, 1)',
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&amp;family=Schibsted+Grotesk:wght@600;700&amp;family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }

    /* Glossy Oval Menu Pill + Spring Press Animation */
    .glossy-nav-pill {
      position: relative;
      overflow: hidden;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.04) 100%);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22), 0 2px 6px rgba(0, 29, 50, 0.18);
      transition: transform 140ms cubic-bezier(0.34, 1.56, 0.64, 1), background 180ms ease, box-shadow 180ms ease;
    }
    .glossy-nav-pill:hover {
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.08) 100%);
      transform: translateX(3px);
    }
    .glossy-nav-pill:active,
    .glossy-nav-pill.is-pressing {
      transform: scale(0.93) !important;
      box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.25), 0 0 0 3px rgba(0, 180, 189, 0.35);
    }
    .glossy-nav-pill.is-active {
      background: linear-gradient(180deg, #1ED5DE 0%, #00B4BD 48%, #008A96 100%);
      box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.68), 0 6px 16px rgba(0, 180, 189, 0.38);
      color: #002022;
    }
    .glossy-nav-pill::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at center, rgba(255, 255, 255, 0.55) 0%, transparent 70%);
      opacity: 0;
      transform: scale(0.3);
      pointer-events: none;
    }
    .glossy-nav-pill.ripple-pop::after {
      animation: pillRipple 420ms cubic-bezier(0.2, 0, 0, 1) forwards;
    }
    @keyframes pillRipple {
      0% { opacity: 0.75; transform: scale(0.3); }
      100% { opacity: 0; transform: scale(1.6); }
    }

    /* Glossy Primary Button */
    .glossy-btn-primary {
      background: linear-gradient(180deg, #0077B6 0%, #005A8D 55%, #004269 100%);
      box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.45), 0 4px 12px rgba(0, 66, 105, 0.28);
      transition: transform 120ms cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 150ms ease;
    }
    .glossy-btn-primary:hover {
      box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.55), 0 6px 16px rgba(0, 180, 189, 0.32);
    }
    .glossy-btn-primary:active {
      transform: scale(0.95);
    }

    @keyframes rowHighlight {
      0% { background-color: #C2FBFF; transform: translateY(-4px); opacity: 0; }
      40% { background-color: #C2FBFF; transform: translateY(0); opacity: 1; }
      100% { background-color: transparent; }
    }
    .animate-row-enter {
      animation: rowHighlight 1200ms cubic-bezier(0.2, 0, 0, 1) forwards;
    }
    @keyframes toastSlideIn {
      0% { transform: translateY(16px) scale(0.96); opacity: 0; }
      100% { transform: translateY(0) scale(1); opacity: 1; }
    }
    .animate-toast-in {
      animation: toastSlideIn 240ms cubic-bezier(0.2, 0, 0, 1) forwards;
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">

  <div class="min-h-[1024px] flex bg-light-surface" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Glossy Deep Ocean Sidebar -->
    <aside class="w-72 shrink-0 min-h-[1024px] bg-light-primary text-light-on-primary flex flex-col justify-between p-gutter-md gap-gutter-lg" data-stitch-vh="min-h-[1024px]===min-h-screen">
      <div class="flex flex-col gap-gutter-lg">
        <!-- Brand Logo Pill Card -->
        <div class="bg-light-surface-container-lowest rounded-lg p-gutter-md flex flex-col gap-gutter-xs shadow-sm">
          <img src="data:image/png;base64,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FDia4K/uc6340mwe4GpgdesoDfY0sJN1CBERab6ZrAOIiIiIiIi0Vl4sATxsHUOkYrOQuAlm1dNsIeDjwAbAesCHZvAZrwD3AdcCpwPXE/zrtWasS5p9gPK/413WURru4wR/lXUIERFpPjVARERERERERkoNEOmeq0ncBtYh3ibN5gPeDbxz6J9zAg8Q/H2muaqUZrsAp1rHaIEjCP671iFERKQdNAJLRERERERERCY5xzrAVJWjsp63jlGbNPsl8DXrGC1wq5ofIiLSCzVARERERERERATgVSBYhxgoafYO4BLKcV8yY9tYBxARkXZRA0REREREREREAI4kcS9ahxgYabYqcBmwsHWUlvgSwT9gHUJERNplZusAIiIiIiIiImLuVeBI6xADI832BW5FzY/huoDgf20dQkRE2kcnQERERERERETkWBL3nHWIzkuzeYC/AOtZR2mR+wh+a+sQIiLSTjoBIiIiIiIiIjLYngUOtA7ReWm2BfASan704mVgXesQIiLSXmqAiIiIiIiIiAy2rUjcq9YhOi3NjgUutI7RQlsQ/FPWIUREpL00AktERERERERkcB1C4v5uHaKz0mw54DxgFesoLfRNgr/COoSIiLSbGiAiIiIiIiIig+kGEneQdYjOSrMEOB+YwzpKC/2e4H9hHUJERNpPI7BEREREREREBs8TwP+zDtFZafYVysvO1fzo3T0Ev7N1CBER6QY1QEREREREREQGy93AMiTuResgnZRmewPHW8doqVeBD1qHEBGR7lADRERERERERGRw3ASsSuJesw7SSWm2NfAr6xgttgHBv2odQkREukMNEBEREREREZHB8DdgLRI3zjpIJ6XZupQXnsvI7EHwN1iHEBGRbtEl6CIiIiIiIiLddwCJO9Q6RGel2SKUd37IyJxA8CdbhxARke5RA0RERERERESku24CdiVxt1kH6bhjgHdah2ipguD3tA4hIiLdpAaIiIiIiIiISPc8DHyTxJ1jHaTz0mxDYDvrGC11B8FvZB1CRES6Sw0QERERERERkW54HSiAjMRdah1mgPyfdYCWeojgP2AdQkREuk0NEBEREREREZH2GQ+8CDwJXAVcDuQk7kXTVIMn3tTWAAANA0lEQVQmzb4JLGwdo4WeAD5kHUJERLpPDRARERERERGReA4FxgATZ/AxDngVeG2yj1eBsUP/82jgOTU8zH3POkALvQisR/DPWQcREZHuUwNEREREREREJI6JwI9I3DjrIFKBNPsIOv3Rq4nAxwn+fusgIiIyGGa2DiAiIiIiIiIyQOa0DiCV+Y51gBbagOD/bR1CREQGhxogIiIiIiIiIiK9SLN3AdtYx2iZTQn+GusQIiIyWNQAERERERERERHpzTromUov9iD4v1iHEBGRwaNf1iIiIiIiIiIivVnPOkCL7E/wJ1uHEBGRwaQGiIiIiIiIiIhIb5x1gJY4kuB/bB1CREQGlxogIiIiIiIiIiLDlWZzACtZx2iBwwneW4cQEZHBpgaIiIiIiIiIiMjwLQS82zpEwx1A8N+zDiEiIjKrdQARERERERERkRaZC5jdOkSDfZvgM+sQIiIioAaIiIiIiIiIiEgv3mEdoMH2IvjjrUOIiIhMogaIiIiIiIiIiMjwzW0doKF2I/jfWocQERGZnBogIiIiIiIiIiLDpwbI232G4P9oHUJEROSt1AARERERERERERm+Z60DNMwmBJ9bhxAREZkaNUBERERERERERIZvNDABmNk6SAOsT/DXWocQERGZFv2yFhEREREREREZvtHAGOsQxt4A1lPzQ0REmk4NEBERERERERGR4RsNvGIdwtBoYB2C/7t1EBERkRlRA0REREREREREZLiCfwO4zzqGkXuAVQj+RusgIiIiw6E7QEREREREREREenM+sJ51iMiuJPgNrUOIiIj0QidARERERERERER6k1sHiOx4NT9ERKSN1AAREREREREREelF8LcCL1jHiOSrBL+XdQgREZGRUANERERERERERKR351gHqNlrQELwx1kHERERGSk1QEREREREREREeneAdYAaPQGsRvCXWgcRERHphxogIiIiIiIiIiK9Cv5R4GLrGDW4FXgvwd9jHURERKRfs1oHEBERERERERFpqW8Am1mHqNBZBP9Z6xAiIiJV0QkQEREREREREZGRCP5e4HzrGBXZT80PERHpGp0AERERERERGbmJ1gFExNwXgFHAvMY5Rupp4FMEf611EBERkarpBIiIiIiIiMjIvWIdQESMBf8C8HnrGCN0CbCMmh8iItJVaoCIiIiIiIiM3MvWAUSkAYL/M3CidYwefZvgNyN4/RwTEZHOUgNERERERERkpBI3zjqCiDRE8F8BLrSOMQzPAasTfGYdREREpG5qgIiIiIiIiIiIVCH4rYDcOsZ0XEDwCxD8LdZBREREYlADRERERERERESkKsFvAlxqHWMq9iT4ra1DiIiIxKQGiIiIiIiISH9esw4gIg0TfAIcbB1jyChgNYI/wTqIiIhIbGqAiIiIiIiI9GeMdQARaaDgfwh8ArC8ZPwPwAoEf5thBhERETNqgIiIiIiIiPTnEesAItJQwV8OLAqcErnyU8AnCH4ngh8XubaIiEhjqAEiIiIiIiLSn1HWAUSkwYJ/ieBTYGngmggVv0fwCw81X0RERAaaGiAiIiIiIiL9GWUdQERaIPiHCP5jwJrAqcBLFa5+K7AnMBfBH17huiIiIq02q3UAERERERGRlnvIOoCItEjwNwK7kmZ7AtsDnwFWBZbqYZUxwF3AJcCZBH9H5TlFREQ6QA0QERERERGR/oyyDiAiLRT8q8BpwGmk2SyUDZA1gRWAhYGFgAWAN4CngSeAJ4EbgFsJ/lmL2CIiIm2iBoiIiIiIiEh/HrQOICItF/wbwANDHyIiIlIR3QEiIiIiIiLSHz2wFBERERFpIDVARERERERE+pG454Hx1jFERERERGRKaoCIiIiIiIj071brACIiIiIiMiU1QERERERERPp3u3UAERERERGZkhogIiIi/7+9+wu9g6zjOP4pw6tMyiUplqubIohSCrxp9Bj2JIMo6A9eRXTTmhSMJO0PuzEjaP0ThldiEQX9gwSnp5CDaQQihjbsn9RGkSisaDQjdNTFGY211G2/c873nPO8XnA4cG5+79/1h+d5AGDrHq4OAAAATmUAAQAA2LqHqgMAAIBTGUAAAAC27tfVAQAAwKkMIAAAAFt3NMmfqyMAAICTDCAAAABb1duzSR6tzgAAAE4ygAAAAMzHT6sDAACAkwwgAAAA8zGtDgAAAE4ygAAAAMzH75I8VR0BAADMGEAAAADmobd/JvlVdQYAADBjAAEAAJifSXUAAAAwYwABAACYn/uqAwAAgBkDCAAAwLz09mCSv1ZnAAAABhAAAIB5u7M6AAAAMIAAAADM27erAwAAAAMIAADAfPV2b5Lj1RkAADA6AwgAAMD8/bg6AAAARmcAAQAAmL9vVgcAAMDoDCAAAADz1puH0AEAoJgBBAAAYDE8hg4AAIUMIAAAAIvxleoAAAAYmQEEAABgEXr7ZZLfVmcAAMCoDCAAAACLc1t1AAAAjMoAAgAAsDjfSfJMdQQAAIzIAAIAALAovT2V5K7qDAAAGJEBBAAAYLH2VQcAAMCIDCAAAACL1NsDSR6qzgAAgNEYQAAAABZvb3UAAACMxgACAACwaL0dSPKH6gwAABiJAQQAAGA5Pl0dAAAAIzGAAAAALENvP0jyt+oMAAAYhQEEAABgefZUBwAAwCgMIAAAAMvS2x1J/lidAQAAIzCAAAAALNfu6gAAABiBAQQAAGCZers7yc+qMwAAYNMZQAAAAJbPKRAAAFgwAwgAAMCy9XYwybeqMwAAYJMZQAAAAGrsSfJsdQQAAGwqAwgAAECF3o4kubE6AwAANpUBBAAAoEpv+5L8pjoDAAA2kQEEAACg1ruqAwAAYBMZQAAAACr19qckn63OAACATWMAAQAAqNbbLUkeq84AAIBNYgABAABYDddVBwAAwCYxgAAAAKyC3h5N8onqDAAA2BQGEAAAgFXR261JDlRnAADAJjCAAAAArJLediY5Up0BAADrzgACAACwenZUBwAAwLozgAAAAKya3h5Lsrs6AwAA1pkBBAAAYBX1tj/J/uoMAABYVwYQAACAVdXb7iTT6gwAAFhHBhAAAIDVdk2SQ9URAACwbgwgAAAAq6y340muSvKv6hQAAFgnBhAAAIBV19uTSd5anQEAAOvEAAIAALAOejuYZEd1BgAArAsDCAAAwLro7f4kO6sz2JLj1QEAAKMwgAAAAKyT3g4k+VB1BufkeHo7Vh0BADAKAwgAAMC66e17ST5SncFZO1odAAAwEgMIAADAOurtjiQfrM7grDxRHQAAMBIDCAAAwLrq7ftJrq3O4Iw9WR0AADASAwgAAMA66+2eJG9P8u/qFF7Qo9UBAAAjMYAAAACsu94eSHJFkmerU3he91YHAACMxAACAACwCXp7JMklSQ5Xp/CcflIdAAAwkhdVBwAAADBnk+m9Sa6uzuAUR9LbtuoIAICROAECAACwaXp7Z5L91Rmc4p7qAACA0RhAAAAANlFvu5Psqs7gvwxSAABL5gosAACATTaZXpnZ2xMXVacM7In0dml1BADAaJwAAQAA2GS9PZzklUnurk4Z2O3VAQAAI3ICBAAAYBST6SeTfK06Y0Db09vh6ggAgNE4AQIAADCK3r6e5C1JHq9OGcgPjR8AADUMIAAAACPp7ZEkr0/ypeqUQdxUHQAAMCpXYAEAAIxqMn1TkjuTbC8u2VS3p7ePVkcAAIzKAAIAADC6yfSLSW6szthA29LbkeoIAIBRuQILAABgdL3dlOQ1Se6vTtkg1xs/AABqOQECAADASZPpziT7MxtEODfT9HZ1dQQAwOgMIAAAAJxuMv1Mkr1Jzq9OWTPHklyc3p6uDgEAGJ0rsAAAADhdb7ckuSzJN6pT1sx7jR8AAKvBCRAAAACe32T6iiQ3J9lVnbLidqW326ojAACYMYAAAABwZibTC5LcmuTD1Skr6Ib09uXqCAAATjKAAAAAcHZmJ0I+leRjSV5eXLMKbk5vn6+OAADgVAYQAAAAzs1kel5mp0FuSPKG4poqn0tvX6iOAADgdAYQAAAAtm4ybUmuT/KeJC8prlmGZ5K8L73dVR0CAMD/ZwABAABgfmbvhHwgszHkiuKaRTmc5B3p7VB1CAAAz80AAgAAwGJMppcm+Xhm12RdVlwzL19Nsie9VXcAAPACDCAAAAAs3mR6SZLrTnyuTPLi2qCz9osk709vf6kOAQDgzBhAAAAAWK7J9KIk1yR5d5IdSV6d1X035GCSventR9UhAACcHQMIAAAAtSbTyzN7L+TaJFcleV2SlxYWPZ1kkmRfevt5YQcAAFtgAAEAAGC1TKYXJnlVZldlvS3Jm5O88cRvi3Ios2uuvpvkvvR2dIF/CwCAJTCAAAAAsB4m0/OSbEvy2iSXn/jenuTiJBckedmJz4UnPucnOZbkH//z/fckjyf5fZLHkjyY3p5e4n8CAMAS/Ae8Gs+2gFZBEQAAAABJRU5ErkJggg==" alt="Logo Permana Net" class="h-9 w-auto object-contain object-left">
          <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
            NOC &amp; Sistem Laporan Gangguan
          </span>
        </div>

        <!-- Oval Glossy Menu Navigation -->
        <nav aria-label="Navigasi utama NOC" class="flex flex-col gap-gutter-sm">
          <button type="button" data-nav="dashboard" class="glossy-nav-pill w-full flex items-center justify-between px-gutter-md py-gutter-sm rounded-full cursor-pointer ripple-pop text-light-on-primary">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">monitoring</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Helpdesk</span>
            </span>
          </button>

          <button type="button" data-nav="laporan" class="glossy-nav-pill w-full flex items-center justify-between px-gutter-md py-gutter-sm rounded-full cursor-pointer ripple-pop is-active">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">report_problem</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Laporan Gangguan</span>
            </span>
            <span id="nav-open-count" class="inline-flex items-center justify-center min-w-6 h-5 px-gutter-xs rounded-full bg-light-error text-light-on-error font-label text-label-md tabular-nums" data-design-text-token="label-md">2</span>
          </button>

          <button type="button" data-nav="tindak-lanjut" class="glossy-nav-pill w-full flex items-center justify-between px-gutter-md py-gutter-sm rounded-full cursor-pointer ripple-pop text-light-on-primary">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">engineering</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Tindak Lanjut</span>
            </span>
          </button>

          <button type="button" data-nav="riwayat" class="glossy-nav-pill w-full flex items-center justify-between px-gutter-md py-gutter-sm rounded-full cursor-pointer ripple-pop text-light-on-primary">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">history</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Riwayat</span>
            </span>
          </button>

          <button type="button" data-nav="notifikasi" class="glossy-nav-pill w-full flex items-center justify-between px-gutter-md py-gutter-sm rounded-full cursor-pointer ripple-pop text-light-on-primary">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">notifications</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Notifikasi</span>
            </span>
            <span id="nav-notif-count" data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" role="status" class="inline-flex items-center justify-center min-w-5 h-5 px-gutter-xs rounded-full bg-light-error text-light-on-error tabular-nums">
              <span class="font-label text-label-md" data-design-text-token="label-md">0</span>
            </span>
          </button>

          <button type="button" data-nav="users" class="glossy-nav-pill w-full flex items-center justify-between px-gutter-md py-gutter-sm rounded-full cursor-pointer ripple-pop text-light-on-primary">
            <span class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">group</span>
              <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Manajemen User</span>
            </span>
          </button>
        </nav>
      </div>

      <!-- Active NOC User Pill -->
      <div class="p-gutter-sm rounded-full bg-light-primary-container flex items-center gap-gutter-sm">
        <div class="w-9 h-9 rounded-full bg-permana-teal text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="font-label text-label-lg" data-design-text-token="label-lg"><?= htmlspecialchars(mb_strtoupper(mb_substr($_SESSION['user']['nama'], 0, 2)), ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="min-w-0 flex-1">
          <p class="font-label text-label-lg text-light-on-primary truncate" data-design-text-token="label-lg"><?= htmlspecialchars($_SESSION['user']['nama'], ENT_QUOTES, 'UTF-8') ?></p>
          <p class="font-mono text-mono-sm text-light-on-primary-container truncate" data-design-text-token="mono-sm">Role: NOC</p>
        </div>
        <a href="logout.php" title="Menu Login / Ganti Akun" aria-label="Menu Login / Ganti Akun" class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary hover:bg-light-secondary flex items-center justify-center shrink-0 transition-transform duration-press-feedback active:scale-95">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
        </a>
      </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- Top Header Bar -->
      <header class="sticky top-0 z-20 bg-light-surface-container-lowest border-b border-light-outline-variant px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <div class="flex items-center gap-gutter-sm">
            <h1 id="active-section-title" class="font-headline text-headline-lg text-light-on-surface whitespace-nowrap" data-design-text-token="headline-lg">Manajemen Laporan Gangguan</h1>
            <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container whitespace-nowrap">
              <span class="material-symbols-outlined text-label-md" aria-hidden="true">check_circle</span>
              <span class="font-label text-label-md tabular-nums" data-design-text-token="label-md">98,4% Uptime</span>
            </span>
          </div>
          
        </div>

        <div class="flex items-center gap-gutter-sm shrink-0">
          <button id="sound-toggle-btn" type="button" aria-pressed="true" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal transition-transform duration-press-feedback ease-press-feedback active:scale-[0.95] cursor-pointer">
            <span id="sound-toggle-icon" class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">volume_up</span>
            <span id="sound-toggle-label" class="font-label text-label-md whitespace-nowrap" data-design-text-token="label-md">Suara Aktif</span>
          </button>

          <a href="logout.php" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-full bg-light-error-container text-light-on-error-container hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal transition-transform duration-press-feedback ease-press-feedback active:scale-[0.95]">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
            <span class="font-label text-label-md whitespace-nowrap" data-design-text-token="label-md">Keluar</span>
          </a>

          <button id="open-modal-btn" data-component-id="button-glossy-icon" data-component-type="button" data-component-variant="with-icon" type="button" class="glossy-btn-primary inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full text-light-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal cursor-pointer">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_circle</span>
            <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Input Laporan Baru</span>
          </button>
        </div>
      </header>

      <!-- Main Content -->
      <main class="p-gutter-lg pb-24 max-w-[1440px] w-full mx-auto flex flex-col gap-section">
        <!-- Row 1: Vibrant KPI Status Cards -->
        <section id="view-kpi" aria-label="Ringkasan status gangguan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch" hidden>
          <div role="button" tabindex="0" data-filter-kpi="Semua" data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive" class="kpi-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-sm hover:border-permana-teal hover:bg-light-secondary-container/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal transition-transform duration-press-feedback ease-press-feedback active:scale-[0.97] cursor-pointer shadow-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">Total Laporan</h2>
              <span class="w-8 h-8 rounded-full bg-light-primary-container/15 text-light-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">dns</span>
              </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
              <p id="kpi-total" class="font-headline text-display-lg text-light-on-surface tabular-nums" data-design-text-token="display-lg">6</p>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Semua node distribusi Permana Net</p>
            </div>
          </div>

          <div role="button" tabindex="0" data-filter-kpi="Terbuka" data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive" class="kpi-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-sm hover:border-light-error hover:bg-light-error-container/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal transition-transform duration-press-feedback ease-press-feedback active:scale-[0.97] cursor-pointer shadow-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">Status: Terbuka</h2>
              <span class="w-8 h-8 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">error</span>
              </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
              <p id="kpi-terbuka" class="font-headline text-display-lg text-light-error tabular-nums" data-design-text-token="display-lg">2</p>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Menunggu penugasan teknisi</p>
            </div>
          </div>

          <div role="button" tabindex="0" data-filter-kpi="Diproses" data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive" class="kpi-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-sm hover:border-warning hover:bg-warning-container/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal transition-transform duration-press-feedback ease-press-feedback active:scale-[0.97] cursor-pointer shadow-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">Status: Diproses</h2>
              <span class="w-8 h-8 rounded-full bg-warning-container text-on-warning-container flex items-center justify-center">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">engineering</span>
              </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
              <p id="kpi-diproses" class="font-headline text-display-lg text-warning tabular-nums" data-design-text-token="display-lg">2</p>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Sedang ditindaklanjuti di lapangan</p>
            </div>
          </div>

          <div role="button" tabindex="0" data-filter-kpi="Selesai" data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive" class="kpi-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col justify-between gap-gutter-sm hover:border-success hover:bg-success-container/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal transition-transform duration-press-feedback ease-press-feedback active:scale-[0.97] cursor-pointer shadow-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
              <h2 class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">Status: Selesai</h2>
              <span class="w-8 h-8 rounded-full bg-success-container text-on-success-container flex items-center justify-center">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">task_alt</span>
              </span>
            </header>
            <div class="flex flex-col gap-gutter-xs">
              <p id="kpi-selesai" class="font-headline text-display-lg text-success tabular-nums" data-design-text-token="display-lg">2</p>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Koneksi kembali normal</p>
            </div>
          </div>
        </section>

        <!-- Row 2: Quick-Input Form -->
        <section id="view-quick-input" aria-label="Input cepat laporan gangguan" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
          <div class="flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
              <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">bolt</span>
              <h2 class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">
                Input Cepat Laporan Gangguan
              </h2>
            </div>
            
          </div>

          <form id="quick-input-form" novalidate class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end">
            <label class="md:col-span-3 flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Judul Gangguan</span>
              <input id="quick-judul" type="text" required placeholder="Contoh: LOS Merah ODP-07 Margahayu" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
            </label>

            <label class="md:col-span-3 flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Lokasi / Node</span>
              <input id="quick-lokasi" type="text" required placeholder="Kec. Bekasi Timur" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
            </label>

            <label class="md:col-span-3 flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Deskripsi Singkat</span>
              <input id="quick-deskripsi" type="text" required placeholder="Redaman &gt; -29 dBm sejak 09:10" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
            </label>

            <div class="md:col-span-3">
              <button data-component-id="button-glossy" data-component-type="button" data-component-variant="primary" type="submit" class="glossy-btn-primary w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full text-light-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal cursor-pointer">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">send</span>
                <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Kirim Laporan</span>
              </button>
            </div>
          </form>
        </section>

        <!-- Row 3: Table LAPORAN_GANGGUAN -->
        <section id="view-laporan" aria-label="Daftar laporan gangguan jaringan" class="flex flex-col gap-gutter-md">
          <!-- Penugasan teknisi ditempatkan di luar tabel agar dropdown mudah digunakan. -->
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md shadow-sm">
            <div class="flex items-center gap-2 mb-3">
              <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">engineering</span>
              <div>
                <h2 class="font-headline text-title-lg text-light-on-surface">Penugasan Teknisi</h2>
                <p class="text-sm text-light-on-surface-variant">Pilih laporan dan teknisi, lalu tugaskan. Kontrol ini berada di luar tabel.</p>
              </div>
            </div>
            <form id="noc-assign-form" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end">
              <label class="md:col-span-5 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Laporan yang akan ditugaskan</span>
                <select id="assign-report-id" required class="w-full min-w-0 px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none" style="padding-right:44px;appearance:none;-webkit-appearance:none;background-image:url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2220%22 height=%2220%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%23475569%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpath d=%22m6 9 6 6 6-6%22/%3E%3C/svg%3E');background-repeat:no-repeat;background-position:right 15px center;background-size:16px;">
                  <option value="">Pilih laporan</option>
                </select>
              </label>
              <label class="md:col-span-5 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Teknisi</span>
                <select id="assign-tech-id" required class="w-full min-w-0 px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none" style="padding-right:44px;appearance:none;-webkit-appearance:none;background-image:url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2220%22 height=%2220%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%23475569%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpath d=%22m6 9 6 6 6-6%22/%3E%3C/svg%3E');background-repeat:no-repeat;background-position:right 15px center;background-size:16px;">
                  <option value="">Pilih teknisi</option>
                </select>
              </label>
              <div class="md:col-span-2">
                <button type="submit" class="glossy-btn-primary w-full inline-flex items-center justify-center gap-2 px-gutter-md py-gutter-sm rounded-full text-light-on-primary">
                  <span class="material-symbols-outlined" aria-hidden="true">assignment_turned_in</span>
                  <span class="font-label text-label-md whitespace-nowrap">Tugaskan</span>
                </button>
              </div>
            </form>
          </div>
          <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter status laporan">
              <button type="button" data-status-filter="Semua" class="filter-chip glossy-btn-primary px-gutter-md py-gutter-xs rounded-full text-light-on-primary cursor-pointer">
                <span class="font-label text-label-md" data-design-text-token="label-md">Semua</span>
              </button>
              <button type="button" data-status-filter="Terbuka" class="filter-chip px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container transition-transform duration-press-feedback ease-press-feedback active:scale-[0.95] cursor-pointer">
                <span class="font-label text-label-md" data-design-text-token="label-md">Terbuka</span>
              </button>
              <button type="button" data-status-filter="Diproses" class="filter-chip px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container transition-transform duration-press-feedback ease-press-feedback active:scale-[0.95] cursor-pointer">
                <span class="font-label text-label-md" data-design-text-token="label-md">Diproses</span>
              </button>
              <button type="button" data-status-filter="Selesai" class="filter-chip px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container transition-transform duration-press-feedback ease-press-feedback active:scale-[0.95] cursor-pointer">
                <span class="font-label text-label-md" data-design-text-token="label-md">Selesai</span>
              </button>
            </div>

            <label data-component-id="input-field-search" data-component-type="input-field" data-component-variant="search" class="relative flex items-center w-full sm:w-80">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-lg" aria-hidden="true">search</span>
              <input id="table-search" type="search" placeholder="Cari ID, judul, atau lokasi..." class="w-full pl-10 pr-gutter-md py-gutter-sm rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
            </label>
          </div>

          <div data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden w-full shadow-sm">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                  <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap">
                      <span class="font-label text-label-md" data-design-text-token="label-md">ID Laporan</span>
                    </th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap">
                      <span class="font-label text-label-md" data-design-text-token="label-md">Judul &amp; Deskripsi Gangguan</span>
                    </th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap">
                      <span class="font-label text-label-md" data-design-text-token="label-md">Lokasi</span>
                    </th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap">
                      <span class="font-label text-label-md" data-design-text-token="label-md">Pelapor</span>
                    </th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap">
                      <span class="font-label text-label-md" data-design-text-token="label-md">Status</span>
                    </th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap">
                      <span class="font-label text-label-md" data-design-text-token="label-md">Tanggal Lapor</span>
                    </th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap">
                      <span class="font-label text-label-md" data-design-text-token="label-md">Teknisi Ditugaskan</span>
                    </th>
                  </tr>
                </thead>
                <tbody id="laporan-tbody" class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- View: Tindak Lanjut (ERD: TINDAK_LANJUT) -->
        <section id="view-tindak-lanjut" aria-label="Tindak lanjut teknisi" class="flex flex-col gap-gutter-md" hidden>
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
            <h2 class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Catat Tindak Lanjut Baru</h2>
            <form id="noc-tl-form" novalidate class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end">
              <label class="md:col-span-3 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">ID Laporan</span>
                <select id="noc-tl-id" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface focus:border-permana-teal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal">
                  <option value="">Pilih laporan</option>
                  <option value="">Pilih laporan</option>
                  <option value="">Pilih laporan</option>
                  <option value="">Pilih laporan</option>
                </select>
              </label>
              <label class="md:col-span-6 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Deskripsi Tindakan</span>
                <input id="noc-tl-desc" type="text" required placeholder="Contoh: Pemeriksaan dan perbaikan jaringan" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
              </label>
              <div class="md:col-span-3">
                <button data-component-id="button-glossy" data-component-type="button" data-component-variant="primary" type="submit" class="glossy-btn-primary w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full text-light-on-primary cursor-pointer">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
                  <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Simpan Tindak Lanjut</span>
                </button>
              </div>
            </form>
          </div>

          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                  <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">ID Tindak Lanjut</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">ID Laporan</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Deskripsi Tindakan</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Petugas</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Tanggal Tindakan</span></th>
                  </tr>
                </thead>
                <tbody id="tl-tbody" class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- View: Riwayat (ERD: RIWAYAT) -->
        <section id="view-riwayat" aria-label="Riwayat perubahan gangguan" class="flex flex-col gap-gutter-md" hidden>
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                  <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">ID Riwayat</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">ID Laporan</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Catatan Pembaruan</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Waktu Update</span></th>
                  </tr>
                </thead>
                <tbody id="riwayat-tbody" class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- View: Notifikasi (ERD: NOTIFIKASI) -->
        <section id="view-notifikasi" aria-label="Daftar notifikasi sistem" class="flex flex-col gap-gutter-md" hidden>
          <div class="flex items-center justify-between">
            <h2 class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Semua Notifikasi Sistem</h2>
            <button id="mark-all-notif-btn" type="button" class="glossy-btn-primary inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full text-light-on-primary cursor-pointer">
              <span id="mark-all-notif-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">done_all</span>
              <span id="mark-all-notif-label" class="font-label text-label-md" data-design-text-token="label-md">Tandai Semua Dibaca</span>
            </button>
          </div>
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm">
            <ul id="notif-full-list" class="divide-y divide-light-outline-variant"></ul>
          </div>
        </section>

        <!-- View: Manajemen User -->
        <section id="view-users" aria-label="Manajemen user" class="flex flex-col gap-gutter-md" hidden>
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md shadow-sm">
            <h2 class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Tambah User Baru</h2>
            <form id="noc-user-form" novalidate class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end">
              <label class="md:col-span-4 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Nama Lengkap</span>
                <input id="user-nama" type="text" required placeholder="Contoh: Andi Kurniawan" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
              </label>
              <label class="md:col-span-3 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Username</span>
                <input id="user-username" type="text" required placeholder="andi.teknisi" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
              </label>
              <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Role</span>
                <select id="user-role" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface focus:border-permana-teal focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-permana-teal">
                  <option value="teknisi">Teknisi</option>
                  <option value="noc">NOC</option>
                  <option value="pelanggan">Pelanggan</option>
                </select>
              </label>
              <label class="md:col-span-3 flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Password awal (minimal 8 karakter)</span>
                <input id="user-password" type="password" minlength="8" required autocomplete="new-password" placeholder="Buat password akun" class="w-full px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface">
              </label>
              <div class="md:col-span-3">
                <button data-component-id="button-glossy" data-component-type="button" data-component-variant="primary" type="submit" class="glossy-btn-primary w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full text-light-on-primary cursor-pointer">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person_add</span>
                  <span class="font-label text-label-lg whitespace-nowrap" data-design-text-token="label-lg">Tambah User</span>
                </button>
              </div>
            </form>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h2 class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Daftar Akun Pengguna</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Kelola data nama, username, role, ID user, serta ganti kata sandi akun yang lupa sandi.</p>
            </div>
            <label class="relative flex items-center w-full sm:w-80">
              <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-lg" aria-hidden="true">search</span>
              <input id="user-search" type="search" placeholder="Cari ID, nama, username, atau role..." class="w-full pl-10 pr-gutter-md py-gutter-sm rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-permana-teal focus:ring-1 focus:ring-permana-teal focus:outline-none">
            </label>
          </div>

          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                  <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">ID User</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Nama</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Username</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap"><span class="font-label text-label-md" data-design-text-token="label-md">Role</span></th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-light-on-surface-variant whitespace-nowrap text-right"><span class="font-label text-label-md" data-design-text-token="label-md">Aksi</span></th>
                  </tr>
                </thead>
                <tbody id="users-tbody" class="divide-y divide-light-outline-variant"></tbody>
              </table>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- Toast Konfirmasi -->
  <div id="success-toast" hidden role="status" aria-live="polite" class="fixed bottom-6 right-6 z-50 flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-inverse-surface text-light-inverse-on-surface shadow-lg animate-toast-in">
    <span class="material-symbols-outlined text-title-lg text-permana-teal" aria-hidden="true">graphic_eq</span>
    <span id="toast-message" class="font-label text-label-lg" data-design-text-token="label-lg">Laporan berhasil disimpan</span>
  </div>

  <script>
    (function () {
      let soundEnabled = localStorage.getItem('permananet_sound') !== 'off';
      let audioCtx = null;

      function getAudioContext() {
        if (!audioCtx) {
          const AC = window.AudioContext || window.webkitAudioContext;
          if (AC) audioCtx = new AC();
        }
        if (audioCtx && audioCtx.state === 'suspended') {
          audioCtx.resume().catch(function () {});
        }
        return audioCtx;
      }

      function playPressSound() {
        if (!soundEnabled) return;
        const ctx = getAudioContext();
        if (!ctx) return;
        const now = ctx.currentTime;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(360, now);
        osc.frequency.exponentialRampToValueAtTime(160, now + 0.045);
        gain.gain.setValueAtTime(0.09, now);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.05);
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(now);
        osc.stop(now + 0.055);
      }

      function playSuccessChime() {
        if (!soundEnabled) return;
        const ctx = getAudioContext();
        if (!ctx) return;
        const now = ctx.currentTime;
        [523.25, 659.25, 783.99].forEach(function (freq, idx) {
          const start = now + idx * 0.085;
          const osc = ctx.createOscillator();
          const gain = ctx.createGain();
          osc.type = 'triangle';
          osc.frequency.setValueAtTime(freq, start);
          gain.gain.setValueAtTime(0.001, start);
          gain.gain.linearRampToValueAtTime(0.14, start + 0.015);
          gain.gain.exponentialRampToValueAtTime(0.001, start + 0.24);
          osc.connect(gain);
          gain.connect(ctx.destination);
          osc.start(start);
          osc.stop(start + 0.26);
        });
      }

      const laporanList = [];

      let activeFilter = 'Semua';
      let searchQuery = '';
      let nextIdCounter = 49;
      let toastTimer = null;

      function showToast(msg) {
        const toast = document.getElementById('success-toast');
        document.getElementById('toast-message').textContent = msg;
        toast.hidden = false;
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.hidden = true; }, 3000);
      }

      function getBadge(status) {
        if (status === 'Terbuka') {
          return '<span data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-error-container text-light-on-error-container"><span class="font-label text-label-md" data-design-text-token="label-md">Terbuka</span></span>';
        }
        if (status === 'Diproses') {
          return '<span data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container"><span class="font-label text-label-md" data-design-text-token="label-md">Diproses</span></span>';
        }
        return '<span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container"><span class="font-label text-label-md" data-design-text-token="label-md">Selesai</span></span>';
      }

      function updateKpis() {
        const terbuka = laporanList.filter(function (x) { return x.status === 'Terbuka'; }).length;
        const diproses = laporanList.filter(function (x) { return x.status === 'Diproses'; }).length;
        const selesai = laporanList.filter(function (x) { return x.status === 'Selesai'; }).length;
        document.getElementById('kpi-total').textContent = laporanList.length;
        document.getElementById('kpi-terbuka').textContent = terbuka;
        document.getElementById('kpi-diproses').textContent = diproses;
        document.getElementById('kpi-selesai').textContent = selesai;
        document.getElementById('nav-open-count').textContent = terbuka;
      }

      function renderTable(highlightId) {
        if (window.PermanaLiveData) return;
        const tbody = document.getElementById('laporan-tbody');
        const q = searchQuery.trim().toLowerCase();
        const filtered = laporanList.filter(function (item) {
          const matchStatus = activeFilter === 'Semua' || item.status === activeFilter;
          const matchQuery = !q || item.id_laporan.toLowerCase().includes(q) || item.judul.toLowerCase().includes(q) || item.lokasi.toLowerCase().includes(q);
          return matchStatus && matchQuery;
        });

        tbody.innerHTML = filtered.map(function (item) {
          const anim = item.id_laporan === highlightId ? 'animate-row-enter' : '';
          return (
            '<tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ' + anim + '">' +
              '<td class="px-gutter-md py-gutter-sm text-light-primary tabular-nums whitespace-nowrap"><span class="font-mono text-mono-sm" data-design-text-token="mono-sm">' + item.id_laporan + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm"><div class="flex flex-col"><span class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">' + item.judul + '</span><span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">' + item.deskripsi + '</span></div></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface"><span class="font-body text-body-md" data-design-text-token="body-md">' + item.lokasi + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface-variant"><span class="font-body text-body-md" data-design-text-token="body-md">' + item.pelapor + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm whitespace-nowrap">' + getBadge(item.status) + '</td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface-variant tabular-nums whitespace-nowrap"><span class="font-body text-body-sm" data-design-text-token="body-sm">' + item.tanggal_lapor + '</span></td>' +
            '</tr>'
          );
        }).join('');
      }

      const tindakLanjutList = [];

      const riwayatList = [];

      const notificationsList = [];

      const usersList = [];

      function renderTindakLanjut(highlightId) {
        const tbody = document.getElementById('tl-tbody');
        if (!tbody) return;
        tbody.innerHTML = tindakLanjutList.map(function (t) {
          const anim = t.id_tl === highlightId ? 'animate-row-enter' : '';
          return (
            '<tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ' + anim + '">' +
              '<td class="px-gutter-md py-gutter-sm text-light-primary tabular-nums whitespace-nowrap"><span class="font-mono text-mono-sm" data-design-text-token="mono-sm">' + t.id_tl + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface tabular-nums whitespace-nowrap"><span class="font-mono text-mono-sm" data-design-text-token="mono-sm">' + t.id_laporan + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface"><span class="font-body text-body-md" data-design-text-token="body-md">' + t.deskripsi + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface-variant"><span class="font-body text-body-md" data-design-text-token="body-md">' + t.teknisi + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface-variant tabular-nums whitespace-nowrap"><span class="font-body text-body-sm" data-design-text-token="body-sm">' + t.tanggal + '</span></td>' +
            '</tr>'
          );
        }).join('');
      }

      function renderRiwayat(highlightId) {
        const tbody = document.getElementById('riwayat-tbody');
        if (!tbody) return;
        tbody.innerHTML = riwayatList.map(function (r) {
          const anim = r.id_riwayat === highlightId ? 'animate-row-enter' : '';
          return (
            '<tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ' + anim + '">' +
              '<td class="px-gutter-md py-gutter-sm text-light-primary tabular-nums whitespace-nowrap"><span class="font-mono text-mono-sm" data-design-text-token="mono-sm">' + r.id_riwayat + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface tabular-nums whitespace-nowrap"><span class="font-mono text-mono-sm" data-design-text-token="mono-sm">' + r.id_laporan + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface"><span class="font-body text-body-md" data-design-text-token="body-md">' + r.catatan + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface-variant tabular-nums whitespace-nowrap"><span class="font-body text-body-sm" data-design-text-token="body-sm">' + r.waktu + '</span></td>' +
            '</tr>'
          );
        }).join('');
      }

      function renderNotifFull() {
        const unread = notificationsList.filter(function (n) { return n.unread; }).length;
        const badge = document.getElementById('nav-notif-count');
        if (badge) {
          const badgeSpan = badge.querySelector('span');
          if (badgeSpan) badgeSpan.textContent = unread;
          badge.hidden = unread === 0;
        }
        const markAllBtn = document.getElementById('mark-all-notif-btn');
        const markAllLabel = document.getElementById('mark-all-notif-label');
        const markAllIcon = document.getElementById('mark-all-notif-icon');
        if (markAllBtn && markAllLabel && markAllIcon) {
          if (unread === 0) {
            markAllBtn.className = 'inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-success-container text-on-success-container transition-transform duration-press-feedback active:scale-[0.95] cursor-pointer';
            markAllIcon.textContent = 'check_circle';
            markAllLabel.textContent = 'Semua Sudah Dibaca';
          } else {
            markAllBtn.className = 'glossy-btn-primary inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full text-light-on-primary cursor-pointer';
            markAllIcon.textContent = 'done_all';
            markAllLabel.textContent = 'Tandai Semua Dibaca';
          }
        }

        const notifListEl = document.getElementById('notif-full-list');
        if (!notifListEl) return;
        notifListEl.innerHTML = notificationsList.map(function (n, idx) {
          return (
            '<li data-notif-idx="' + idx + '" class="noc-notif-item px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-md hover:bg-light-surface-container-low cursor-pointer ' + (n.unread ? 'bg-light-secondary-container/25' : '') + '">' +
              '<div class="flex flex-col gap-gutter-xs">' +
                '<span class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">' + n.pesan + '</span>' +
                '<span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">' + n.waktu + '</span>' +
              '</div>' +
              '<span class="px-gutter-sm py-gutter-xs rounded-full font-label text-label-md ' + (n.unread ? 'bg-light-error-container text-light-on-error-container' : 'bg-light-surface-container text-light-on-surface-variant') + '" data-design-text-token="label-md">' + (n.unread ? 'Belum Dibaca' : 'Sudah Dibaca') + '</span>' +
            '</li>'
          );
        }).join('');

        document.querySelectorAll('.noc-notif-item').forEach(function (el) {
          el.addEventListener('click', function () {
            const idx = Number(el.getAttribute('data-notif-idx'));
            if (notificationsList[idx] && notificationsList[idx].unread) {
              notificationsList[idx].unread = false;
              playPressSound();
              renderNotifFull();
            }
          });
        });
      }

      function renderUsers(highlightId) {
        const tbody = document.getElementById('users-tbody');
        if (!tbody) return;
        tbody.innerHTML = usersList.map(function (u) {
          const anim = u.id_user === highlightId ? 'animate-row-enter' : '';
          return (
            '<tr class="hover:bg-light-surface-container-low transition-colors duration-state-change ' + anim + '">' +
              '<td class="px-gutter-md py-gutter-sm text-light-primary tabular-nums whitespace-nowrap"><span class="font-mono text-mono-sm" data-design-text-token="mono-sm">' + u.id_user + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface"><span class="font-label text-label-lg" data-design-text-token="label-lg">' + u.nama + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm text-light-on-surface-variant"><span class="font-mono text-mono-sm" data-design-text-token="mono-sm">@' + u.username + '</span></td>' +
              '<td class="px-gutter-md py-gutter-sm whitespace-nowrap"><span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md" data-design-text-token="label-md">' + u.role + '</span></td>' +
            '</tr>'
          );
        }).join('');
      }

      const navMeta = {
        'dashboard': { title: 'Helpdesk', subtitle: 'Pusat layanan gangguan Permana Net • Pantau laporan, penugasan teknisi, tindak lanjut, dan riwayat' },
        'laporan': { title: 'Manajemen Laporan Gangguan', subtitle: 'Daftar lengkap entitas LAPORAN_GANGGUAN beserta status dan filter cepat' },
        'tindak-lanjut': { title: 'Log Tindak Lanjut Teknisi', subtitle: 'Pantau dan tambahkan entri TINDAK_LANJUT untuk setiap laporan gangguan aktif' },
        'riwayat': { title: 'Riwayat Perubahan Gangguan', subtitle: 'Kronologi lengkap entitas RIWAYAT dari pembuatan tiket hingga penyelesaian' },
        'notifikasi': { title: 'Pusat Notifikasi Sistem', subtitle: 'Daftar entitas NOTIFIKASI untuk pembaruan tiket dan status jaringan' },
        'users': { title: 'Manajemen User & Ganti Sandi', subtitle: 'Lihat ID User, nama, username, role, edit data akun, serta ganti kata sandi pengguna' }
      };

      function switchNocView(navKey) {
        const meta = navMeta[navKey] || navMeta['dashboard'];
        const titleEl = document.getElementById('active-section-title');
        const subEl = document.getElementById('active-section-subtitle');
        if (titleEl) titleEl.textContent = meta.title;
        if (subEl) subEl.textContent = meta.subtitle;

        const viewKpi = document.getElementById('view-kpi');
        const viewQuick = document.getElementById('view-quick-input');
        const viewLaporan = document.getElementById('view-laporan');
        const viewTl = document.getElementById('view-tindak-lanjut');
        const viewRiwayat = document.getElementById('view-riwayat');
        const viewNotif = document.getElementById('view-notifikasi');
        const viewUsers = document.getElementById('view-users');

        if (viewKpi) viewKpi.hidden = navKey !== 'dashboard';
        if (viewQuick) viewQuick.hidden = (navKey !== 'dashboard' && navKey !== 'laporan');
        if (viewLaporan) viewLaporan.hidden = (navKey !== 'dashboard' && navKey !== 'laporan');
        if (viewTl) viewTl.hidden = navKey !== 'tindak-lanjut';
        if (viewRiwayat) viewRiwayat.hidden = navKey !== 'riwayat';
        if (viewNotif) viewNotif.hidden = navKey !== 'notifikasi';
        if (viewUsers) viewUsers.hidden = navKey !== 'users';
      }

      // Glossy Oval Menu Press Animation + Active Switch + View Switching
      document.querySelectorAll('.glossy-nav-pill').forEach(function (pill) {
        pill.addEventListener('click', function () {
          playPressSound();
          pill.classList.remove('ripple-pop');
          void pill.offsetWidth;
          pill.classList.add('is-pressing', 'ripple-pop');
          setTimeout(function () { pill.classList.remove('is-pressing'); }, 180);

          document.querySelectorAll('.glossy-nav-pill').forEach(function (p) {
            p.classList.remove('is-active');
            p.classList.add('text-light-on-primary');
          });
          pill.classList.add('is-active');
          pill.classList.remove('text-light-on-primary');

          switchNocView(pill.getAttribute('data-nav'));
        });
      });

      document.getElementById('sound-toggle-btn').addEventListener('click', function () {
        soundEnabled = !soundEnabled;
        localStorage.setItem('permananet_sound', soundEnabled ? 'on' : 'off');
        if (window.PermanaSound) window.PermanaSound.setEnabled(soundEnabled);
        this.setAttribute('aria-pressed', String(soundEnabled));
        document.getElementById('sound-toggle-icon').textContent = soundEnabled ? 'volume_up' : 'volume_off';
        document.getElementById('sound-toggle-label').textContent = soundEnabled ? 'Suara Aktif' : 'Suara Nonaktif';
        if (soundEnabled && !window.PermanaSound) playSuccessChime();
      });

      const quickInputForm = document.getElementById('quick-input-form');
      if (quickInputForm) {
        quickInputForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const judulEl = document.getElementById('quick-judul');
          const lokasiEl = document.getElementById('quick-lokasi');
          const descEl = document.getElementById('quick-deskripsi');
          const judul = judulEl.value.trim();
          const lokasi = lokasiEl.value.trim();
          const deskripsi = descEl.value.trim();
          if (!judul || !lokasi || !deskripsi) {
            playPressSound();
            (!judul ? judulEl : (!lokasi ? lokasiEl : descEl)).focus();
            showToast('Mohon lengkapi judul, lokasi, dan deskripsi laporan');
            return;
          }
          const newId = 'LPG-2026-0' + nextIdCounter++;
          const newRwyId = 'RW-2026-' + (106 + nextIdCounter);
          const now = new Date();
          const jam = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
          laporanList.unshift({
            id_laporan: newId,
            judul: judul,
            deskripsi: deskripsi,
            lokasi: lokasi,
            pelapor: 'NOC',
            status: 'Terbuka',
            tanggal_lapor: '13 Des 2026, ' + jam
          });
          riwayatList.unshift({
            id_riwayat: newRwyId,
            id_laporan: newId,
            catatan: 'Laporan gangguan baru "' + judul + '" dibuat oleh NOC.',
            waktu: '13 Des 2026, ' + jam
          });
          notificationsList.unshift({
            id: 'NTF-' + Date.now(),
            waktu: 'Baru saja',
            pesan: 'Laporan baru ' + newId + ': ' + judul,
            unread: true
          });
          this.reset();
          updateKpis();
          renderTable(newId);
          renderRiwayat(newRwyId);
          renderNotifFull();
          playSuccessChime();
          showToast('Laporan ' + newId + ' berhasil disimpan');
        });
      }

      const nocTlForm = document.getElementById('noc-tl-form');
      if (nocTlForm) {
        nocTlForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const idLap = document.getElementById('noc-tl-id').value;
          const descEl = document.getElementById('noc-tl-desc');
          const desc = descEl.value.trim();
          if (!desc) {
            playPressSound();
            descEl.focus();
            showToast('Mohon isi deskripsi tindakan terlebih dahulu');
            return;
          }
          const now = new Date();
          const jam = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
          const newTlId = 'TL-2026-0' + (22 + tindakLanjutList.length);
          const newRwyId = 'RW-2026-' + (106 + riwayatList.length);
          tindakLanjutList.unshift({
            id_tl: newTlId,
            id_laporan: idLap,
            deskripsi: desc,
            teknisi: '',
            tanggal: '13 Des 2026, ' + jam
          });
          riwayatList.unshift({
            id_riwayat: newRwyId,
            id_laporan: idLap,
            catatan: 'Tindak lanjut ditambahkan: ' + desc,
            waktu: '13 Des 2026, ' + jam
          });
          descEl.value = '';
          renderTindakLanjut(newTlId);
          renderRiwayat(newRwyId);
          playSuccessChime();
          showToast('Tindak lanjut untuk ' + idLap + ' berhasil disimpan');
        });
      }

      const nocUserForm = document.getElementById('noc-user-form');
      if (nocUserForm) {
        nocUserForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const namaEl = document.getElementById('user-nama');
          const usernameEl = document.getElementById('user-username');
          const nama = namaEl.value.trim();
          const username = usernameEl.value.trim();
          const role = document.getElementById('user-role').value;
          if (!nama || !username) {
            playPressSound();
            (!nama ? namaEl : usernameEl).focus();
            showToast('Mohon isi nama lengkap dan username terlebih dahulu');
            return;
          }
          const newUserId = 'USR-00' + (usersList.length + 1);
          usersList.unshift({
            id_user: newUserId,
            nama: nama,
            username: username.replace(/^@+/, ''),
            role: role
          });
          namaEl.value = '';
          usernameEl.value = '';
          renderUsers(newUserId);
          playSuccessChime();
          showToast('User ' + nama + ' (' + role + ') berhasil ditambahkan');
        });
      }

      const markAllNotifBtn = document.getElementById('mark-all-notif-btn');
      if (markAllNotifBtn) {
        markAllNotifBtn.addEventListener('click', function () {
          const hadUnread = notificationsList.some(function (n) { return n.unread; });
          notificationsList.forEach(function (n) { n.unread = false; });
          renderNotifFull();
          if (hadUnread) {
            playSuccessChime();
            showToast('Semua notifikasi ditandai sudah dibaca');
          } else {
            playPressSound();
            showToast('Semua notifikasi sudah dibaca');
          }
        });
      }

      document.querySelectorAll('.filter-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
          playPressSound();
          activeFilter = chip.getAttribute('data-status-filter');
          document.querySelectorAll('.filter-chip').forEach(function (c) {
            c.className = 'filter-chip px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container transition-transform duration-press-feedback ease-press-feedback active:scale-[0.95] cursor-pointer';
          });
          chip.className = 'filter-chip glossy-btn-primary px-gutter-md py-gutter-xs rounded-full text-light-on-primary cursor-pointer';
          renderTable();
        });
      });

      document.querySelectorAll('.kpi-card').forEach(function (card) {
        card.addEventListener('click', function () {
          playPressSound();
          const f = card.getAttribute('data-filter-kpi');
          const chip = document.querySelector('.filter-chip[data-status-filter="' + f + '"]');
          if (chip) chip.click();
        });
      });

      document.getElementById('table-search').addEventListener('input', function () {
        searchQuery = this.value;
        renderTable();
      });

      document.getElementById('open-modal-btn').addEventListener('click', function () {
        playPressSound();
        const lapPill = document.querySelector('.glossy-nav-pill[data-nav="laporan"]');
        if (lapPill) {
          document.querySelectorAll('.glossy-nav-pill').forEach(function (p) {
            p.classList.remove('is-active');
            p.classList.add('text-light-on-primary');
          });
          lapPill.classList.add('is-active');
          lapPill.classList.remove('text-light-on-primary');
        }
        switchNocView('laporan');
        const judulInput = document.getElementById('quick-judul');
        if (judulInput) {
          judulInput.focus();
          judulInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        showToast('Silakan isi formulir input cepat laporan');
      });

      updateKpis();
      renderTable();
      renderTindakLanjut();
      renderRiwayat();
      renderNotifFull();
      renderUsers();
    })();
  </script>


<script src="assets/app.js?v=20261220-livefix1"></script>

<div id="dashboard-profile-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="profile-modal-title">
 <div class="w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-xl bg-white p-5 shadow-2xl">
  <div class="flex items-center justify-between gap-3 mb-4"><div><h2 id="profile-modal-title" class="text-xl font-bold text-slate-900">Edit Dashboard Pengguna</h2><p id="profile-modal-subtitle" class="text-sm text-slate-500">Atur informasi yang tampil di dashboard akun.</p></div><button type="button" id="profile-modal-close" class="rounded-full px-3 py-2 bg-slate-100">Tutup</button></div>
  <form id="dashboard-profile-form" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
   <input type="hidden" id="profile-user-id">
   <label class="text-sm font-semibold">Nama lengkap<input id="profile-account-name" required class="mt-1 w-full rounded-lg border p-2 font-normal"></label>
   <label class="text-sm font-semibold">Username<input id="profile-account-username" required class="mt-1 w-full rounded-lg border p-2 font-normal"></label>
   <div id="profile-fields" class="col-span-full grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
   <div class="col-span-full flex justify-end gap-2 pt-3"><button type="button" id="profile-modal-cancel" class="rounded-full border px-4 py-2">Batal</button><button type="submit" class="rounded-full bg-sky-800 text-white px-5 py-2 font-semibold">Simpan Pengaturan Dashboard</button></div>
  </form>
 </div>
</div>

<script src="assets/profile-admin.js?v=20261220-1"></script>
</body></html>