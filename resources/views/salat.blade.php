<!DOCTYPE html>
<html lang="en">
<head>
    <!-- <title>Global Salat</title> -->
    <title>Global Salat</title>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="Global Salat">
    <meta name="description" content="Global Salat sends salawat on the Prophet from all countries. Join us in this noble cause.">
    <meta name="author" content="Anonymous">
    <meta name="keywords" content="Global Salat, Send Salat, Sending Prayers, Prophet Muhammad, Prayers on the Prophet,Sending Salat on the Prophet, Islamic Prayers, Worldwide Prayers ,اللهم صل وسلم على نبينا محمد, صلاة جماعية, محمد صل الله عليه وسلم,اللهم صل وسلم وبارك على سيدنا محمد, صل الله عليه وسلم, صلاة جماعية, صلاة على الرسول, رسول الله, استغفار, صل على النبي">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://globalsalat/">
    <meta property="og:title" content="Global Salat - Sending Salawat on the Prophet from All Countries">
    <meta property="og:description" content="Global Salat sends salawat on the Prophet from all countries. Join us in this noble cause.">
    <meta property="og:image" content="{{ asset('images/icon.png') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://globalsalat/">
    <meta name="twitter:title" content="Global Salat - Sending Salawat on the Prophet from All Countries">
    <meta name="twitter:description" content="Global Salat sends salawat on the Prophet from all countries. Join us in this noble cause.">
    <meta name="twitter:image" content="{{ asset('images/icon.png') }}">

    <!-- Canonical Tag -->
    <link rel="canonical" href="https://globalsalat/">

    <!-- Favicon -->
    <!-- <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon"> -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/icon.png') }}">
    <link rel="icon" type="image/png" sizes="1080x1080" href="{{ asset('images/icon.png') }}">

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Global Salat",
      "url": "https://globalsalat/",
      "logo": "{{ asset('images/icon.png') }}",
      "description": "Global Salat sends salawat on the Prophet from all countries. Join us in this noble cause."
    }
    </script>
    <!-- links css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css\app.css') }}">
</head>
<body>
  
<div id="app" class="application df-fdc-jcc-aic w-100 h-100">
  <router-view></router-view>
</div>
<script src="{{ asset('js\app.js')}}" ></script>

<script>
document.addEventListener('contextmenu', function(e) {
    // e.preventDefault();
});
document.addEventListener('keydown', function(e) {
  if (e.key === "F12" || e.keyCode === 123) {
        e.preventDefault();
    }
  if (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'i')) {
        e.preventDefault();
    }
  if (e.ctrlKey && e.shiftKey && (e.key === 'C' || e.key === 'c')) {
        e.preventDefault();
    }
  if (e.ctrlKey && (e.key === 'U' || e.key === 'u')) {
        e.preventDefault();
    }
});
</script>


</body>
</html>