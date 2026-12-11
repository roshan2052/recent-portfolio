<!DOCTYPE html>
<html lang="en" x-data="app()" :class="{'dark':dark}" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Roshan — Freelance UI/UX Designer and Frontend Developer. Fast, clean and accessible digital products.">
<meta name="keywords" content="freelance developer, UI designer, portfolio, Tailwind CSS, Alpine.js">
<meta name="author" content="Eliott">
<meta property="og:title" content="Roshan — Freelance UI/UX Designer">
<meta property="og:description" content="I design and build digital products that people love to use.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://eliott.dev">
<title>Roshan — Software Devloper</title>

<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=PT+Sans:ital,wght@0,400;0,700;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">

<script>
  tailwind.config = {
    darkMode: 'class',
    theme: {
      extend: {
        fontFamily: { display: ['PT Sans','sans-serif'], body: ['DM Sans','sans-serif'] },
        colors: { accent: '#FF6B2B', 'accent-light': '#FF8F5C' }
      }
    }
  }
</script>

 <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

</head>

<body class="bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased">

<!-- ═══ NAV ═══ -->
@include('components.header')


<main>

<!-- ═══ HERO ═══ -->
@include('includes.hero')

<!-- ═══ SERVICES ═══ -->
@include('includes.services')

@include('includes.work')

<!-- ═══ ABOUT ═══ -->
@include('includes.about')

<!-- ═══ TESTIMONIALS ═══ -->
@include('includes.testimonials')

<!-- ═══ BLOG ═══ -->
@include('includes.blog') 

<!-- ═══ CONTACT ═══ -->
@include('includes.contact')

</main>

<!-- ═══ Footer ═══ -->
@include('components.footer')

<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
