<?php
$pageTitle = $pageTitle ?? 'Portal Resmi — Politeknik Negeri Banjarmasin';
$pageDescription = $pageDescription ?? 'Portal resmi Politeknik Negeri Banjarmasin (Poliban). Pendidikan tinggi vokasi unggul, berwibawa, dan berdaya saing global.';
$bodyClass = $bodyClass ?? 'bg-light-surface text-light-on-surface';
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'deep-navy': '#0F172A',
            'navy-surface': '#131B2E',
            'navy-elevated': '#283044',
            'warm-gold': '#D97706',
            'on-warm-gold': '#0F172A',
            'warm-gold-hover': '#FA9129',
            'warm-gold-tint': '#FFEDE3',
            'on-warm-gold-tint': '#4D2600',
            'warm-gold-text': '#904D00',
            'pure-white': '#FFFFFF',
            'soft-gray': '#F8FAFC',
            'light-primary': '#0F172A',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#DAE2FD',
            'light-on-primary-container': '#131B2E',
            'light-secondary': '#904D00',
            'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#FFEDE3',
            'light-on-secondary-container': '#4D2600',
            'light-surface': '#FFFFFF',
            'light-surface-container-low': '#F8FAFC',
            'light-surface-container': '#EEF0FF',
            'light-surface-container-high': '#E2E2E9',
            'light-on-surface': '#0F172A',
            'light-on-surface-variant': '#3F465C',
            'light-outline': '#565E74',
            'light-outline-variant': '#C6C6CD',
            'light-error': '#BA1A1A',
            'light-on-error': '#FFFFFF',
            'dark-primary': '#BEC6E0',
            'dark-on-primary': '#131B2E',
            'dark-primary-container': '#283044',
            'dark-on-primary-container': '#DAE2FD',
            'dark-secondary': '#FFB77D',
            'dark-on-secondary': '#4D2600',
            'dark-secondary-container': '#6E3900',
            'dark-on-secondary-container': '#FFEDE3',
            'dark-surface': '#0F172A',
            'dark-surface-container-low': '#131B2E',
            'dark-surface-container': '#283044',
            'dark-surface-container-high': '#3F465C',
            'dark-on-surface': '#FEFBFF',
            'dark-on-surface-variant': '#BEC6E0',
            'dark-outline': '#8990A8',
            'dark-outline-variant': '#3F465C',
            'dark-error': '#FFB4AB',
            'dark-on-error': '#690005',
          },
          borderRadius: {
            'sm': '6px',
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
            'section-sm': '48px',
            'section-lg': '80px',
            'page-margin': '64px',
          },
          fontFamily: {
            'display': ['"Plus Jakarta Sans"', 'sans-serif'],
            'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
          },
          fontSize: {
            'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-1px', fontWeight: '800' }],
            'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '800' }],
            'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-md': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-sm': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
            'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['15px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['15px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '600' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.3px', fontWeight: '600' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '250ms',
            'surface-exit': '150ms',
          },
          transitionDelay: {
            'state-change': '0ms',
            'surface-enter': '0ms',
            'surface-exit': '0ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
            'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
          },
        },
      },
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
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
  </style>
</head>
<body class="min-h-screen <?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8'); ?> font-body antialiased flex flex-col">
