
<?php $nameofProject = 'Stila Structure';?>
<?php $nop = 'Stila | Design & Build'; ?>
<?php $url = explode('/', $_SERVER['SCRIPT_NAME']); $url = end($url); ?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= !empty($pt) ? $pt.' - ' : ''; ?><?= $nop; ?></title>
    @if(isset($seo))
    <meta name="keywords" content="{{ $seo->seo_keywords }}">
    <meta name="description" content="{{ $seo->seo_description }}">
    <?php $pageTitle = $seo->seo_title;?>
    @endif
    <link rel="shortcut icon" href="../assets/image/trademark/favicon.png" type="image/x-icon">
    <!-- Önbellek tutmasın diye ekledim; '?id<?= rand(); ?>' yazısını silersin -->
    <link rel="stylesheet" href="../assets/css/tailwind.css?id<?= rand(); ?>">
    <link rel="stylesheet" href="../assets/css/style.css?id<?= rand(); ?>">
    <?php $code = \App\Models\Code::where('lang', app()->getLocale())->first(); ?>
    <?php $language = App\Models\Language::where('lang_code', app()->getLocale())->first(); 
        //dd($language);
    ?>  
    {!! $code->ga_code ?? '' !!}
    {!! $code->yandex_metrica_code ?? '' !!}
    {!! $code->facebook_pixel_code ?? '' !!}
    {!! $code->microsoft_clarity_code ?? '' !!}
    {!! $code->google_tag_manager_head_code ?? '' !!}
</head>

<body class="select-none"> <!-- Bu class kaldırılırsa sitede yazı seçilebilir hale gelecektir -->



<header class="header-field group/header block z-80 h-[110px] lg:h-[90px] fixed w-full left-0 top-0 duration-450 will-change-[height,_transform] [&.is-fixed]:!top-0 [&.is-fixed]:!translate-y-0 [&.is-fixed]:bg-mine-shaft-900 [&.is-hidden.is-fixed]:!-translate-y-full [&.no-scroll]:absolute [&.no-scroll]:!transform-none [&.no-scroll]:!shadow-none<?= !empty($mc) ? ' '.$mc : ''; ?>">
    <div class="wrapper max-w-[1440px] mx-auto w-full h-full px-[30px] flex items-center justify-between">
        <a href="index.php" class="logo-wrapper block max-w-[130px] xs:max-w-[110px] w-full">
            <svg class="w-full block" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 133.04 65">
                <defs><linearGradient id="logo-gradient" x1="29.37" y1="73.55" x2="69.54" y2="12.16" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fff"/><stop offset=".9" stop-color="#fdbb1f"/></linearGradient></defs>
                <path class="fill-[url(#logo-gradient)]" d="m121.74,21.18l-.24.11c.11-4.02-3.08-6.4-5.56-7.73-5.23-2.58-10.31-4.97-15.47-7.45-5.01-2.78-10.94-4.3-16.65-4.52-5.75-.32-11.61.56-16.84,2.87l-11.98,4.47,11.07-3.76c10.5-4.12,23.07-3.12,32.8,2.48,4.82,2.5,9.53,4.86,14.45,7.47,1.78,1.02,3.97,2.65,4.9,5.08l-.24.2c-.91-2.37-3.1-3.91-4.9-4.88-4.95-2.45-9.75-4.69-14.65-7.05-9.7-5.19-21.83-5.77-31.73-1.52l-11.33,4.25,10.42-3.56c9.94-3.89,21.84-2.95,31.04,2.36,4.54,2.36,8.98,4.58,13.63,7.05,1.22.69,2.65,1.69,3.69,3.08l-.3.19c-1.04-1.28-2.43-2.21-3.64-2.86-4.69-2.3-9.22-4.41-13.83-6.62-9.18-4.9-20.62-5.41-29.97-1.39l-10.7,4.02,9.77-3.34c9.36-3.67,20.6-2.76,29.28,2.23,4.27,2.23,8.44,4.32,12.81,6.64.61.35,1.3.8,1.95,1.34l-.35.26c-.63-.46-1.26-.85-1.85-1.17-4.43-2.15-8.7-4.12-13.04-6.19-8.62-4.6-19.42-5.06-28.19-1.26l-10.03,3.8,9.12-3.12c8.81-3.45,19.36-2.61,27.52,2.08,3.84,1.98,7.55,3.88,11.46,5.93l-.45.33c-3.88-1.87-7.64-3.6-11.46-5.41-8.1-4.28-18.21-4.69-26.43-1.11l-9.4,3.58,8.47-2.89c8.25-3.21,18.12-2.41,25.76,1.95,2.41,1.24,4.77,2.45,7.18,3.69l-.02.02-.54.46c-2.36-1.11-4.71-2.21-7.08-3.32-7.6-3.97-17-4.32-24.66-.98l-11.18,4.32-6.98-4.33-2.26-1.41v9.31l-5.37,2.07h-18.5c-2.86,0-5.27.95-7.12,2.82-1.87,1.87-2.8,4.04-2.8,6.62s.91,4.75,2.78,6.62c1.85,1.85,4.25,2.8,7.12,2.8h2.98c.37.28.74.56,1.12.85h-11.42l-.33,1h0c-5.22-4.46-10.25-8.82-10.25-8.83h.04C1.61,37.09.13,34.88,0,31.94c-.07-4.06,3.21-6.9,6.05-8.1,5.71-2.13,10.89-3.76,16.36-5.67L66.33,2.64C71.62.45,78.11-.37,83.91.15c5.82.35,12.09,2.17,16.99,5.1,5.1,2.65,10.07,5.16,15.26,7.9,2.48,1.41,5.69,3.93,5.58,8.03ZM22.88,55.52c.91.76,1.6,1.31,1.93,1.56,4.56,3.34,7.83,6.19,11.83,6.47,5.23.59,9.22-.87,12.76-4.65-8.27.51-9.3-1.08-12.46-3.51-.56.09-1.14.14-1.74.14h-12.32Z"/>
                <path class="letter fill-white" d="m41.32,51.63c1.56-1.54,2.34-3.52,2.34-5.64s-.8-4.12-2.34-5.66c-1.54-1.56-3.56-2.34-6.1-2.34h-12.26c-.57,0-1.06-.19-1.45-.57-.37-.39-.56-.8-.56-1.32s.19-.96.56-1.34c.37-.35.82-.54,1.34-.54h16.6l1.98-5.82h-20.17c-2.47,0-4.49.78-6.08,2.37-1.59,1.59-2.36,3.41-2.36,5.58s.76,3.99,2.36,5.58c1.59,1.59,3.62,2.36,6.08,2.36h12.81c.54,0,.98.19,1.35.57.39.33.57.85.57,1.35s-.19.93-.57,1.32c-.39.39-.85.57-1.47.57H15.02l-1.98,5.92h22.18c2.54,0,4.56-.85,6.1-2.41Z"/>
                <path class="letter fill-white" d="m48.75,51.89c1.43,1.41,3.63,2.11,6.55,2.11h11.44l2.1-6.12h-10.87c-1.17,0-1.98-.26-2.43-.76-.43-.52-.63-1.26-.63-2.21v-10.68h6.6l1.98-5.86h-8.59v-5.03l-8.27-5.14-.02-.02v10.18h-3.26l-1.98,5.86h5.27v11.68c0,2.56.7,4.56,2.11,5.97Z"/>
                <g class="letter"><path class="fill-white" d="m71.12,54.02v-25.59l7.96,5.58v20.03h-7.96v-.02Z"/><path class="fill-[#fdb917]" d="m71.12,26.13v-7.79l7.96,5.56v7.81l-7.96-5.58Z"/></g>
                <path class="letter fill-white" d="m81.76,54.02V18.29l7.96,5.58v30.17h-7.96v-.02Z"/>
                <path class="letter fill-white" d="m116.22,43.08h-13.94c-.72,0-1.35.26-1.85.76-.46.48-.74,1.08-.76,1.78.02.65.3,1.22.76,1.74.54.5,1.21.76,1.93.76h13.85v-5.04h.02Zm-16.08,10.89c-2.5,0-4.62-.83-6.32-2.48-1.65-1.65-2.48-3.56-2.48-5.69s.83-4.27,2.48-5.9c1.65-1.65,3.73-2.45,6.32-2.45h11.57c1.85,0,3.34.7,4.53,2.13v-2.8c0-.7-.26-1.28-.78-1.78-.52-.54-1.22-.8-2.08-.8h-19.53l1.97-5.8h20.68c2.54,0,4.49.7,5.9,2.11,1.41,1.39,2.11,3.65,2.11,6.81l-.13,24.16-7.57-7.34-.06-2.91c-1.3,1.8-2.87,2.71-4.69,2.71h-11.87l-.06.04Z"/>
                <path class="letter fill-white" d="m130.26,24.61c.76,0,1.43.28,1.97.82.54.54.82,1.19.82,1.97s-.28,1.43-.82,1.97c-.54.54-1.19.82-1.97.82s-1.43-.28-1.97-.82c-.54-.54-.82-1.19-.82-1.97s.28-1.43.82-1.97c.54-.54,1.19-.82,1.97-.82Zm0,.54c-.61,0-1.15.22-1.58.65-.43.43-.65.96-.65,1.58s.22,1.15.65,1.58c.43.43.96.65,1.58.65s1.15-.22,1.58-.65c.43-.43.65-.96.65-1.58s-.22-1.15-.65-1.58c-.43-.43-.96-.65-1.58-.65Zm1.3,3.71h-.74l-.24-.48c-.07-.17-.17-.32-.28-.43-.11-.13-.19-.2-.26-.24-.07-.04-.19-.06-.35-.06h-.11v1.21h-.59v-2.95h1.45c.28,0,.52.07.69.22.17.15.24.35.24.61,0,.46-.26.74-.8.82.13.06.22.11.3.2.07.09.18.24.33.5l.33.59h.04Zm-1.96-1.67h.61c.37,0,.54-.13.54-.41s-.2-.41-.61-.41h-.56v.82h.02Z"/>
                <path class="sentence fill-white" d="m56.62,58.23h2.23c.85,0,1.54.24,2.04.7.5.46.76,1.08.76,1.84s-.26,1.41-.76,1.85c-.5.45-1.24.67-2.17.67h-2.1v-5.06Zm1.26.93v3.21h.82c.54,0,.95-.15,1.22-.44.28-.3.43-.69.43-1.17s-.15-.89-.43-1.17c-.28-.28-.7-.43-1.24-.43h-.82.02Zm8.64,3.08v.69c-.41.3-.93.45-1.52.45s-1.08-.17-1.45-.48c-.35-.32-.54-.74-.54-1.28s.17-.95.5-1.28c.33-.33.76-.5,1.3-.5s.96.19,1.3.54c.33.35.5.83.46,1.43h-2.45c.02.32.13.56.33.72.2.17.46.26.8.26s.83-.17,1.26-.48v-.06Zm-2.37-1.04h1.48c-.06-.5-.3-.74-.74-.74s-.69.24-.74.74Zm6.23-1.15v.76c-.41-.26-.8-.37-1.15-.37s-.39.09-.39.26.02.09.07.13c.06.04.26.15.63.28.37.15.61.32.76.5.15.19.22.39.22.61,0,.35-.13.63-.37.82-.24.19-.59.3-1.04.3s-.87-.07-1.22-.24v-.76c.44.19.82.3,1.11.3s.52-.09.52-.26-.04-.13-.09-.19c-.06-.06-.28-.17-.65-.3-.37-.15-.61-.3-.76-.46-.13-.17-.2-.37-.2-.57,0-.32.13-.56.39-.76.26-.2.59-.3,1.02-.3s.78.09,1.11.26h.04Zm1.52-1.3c0-.17.06-.3.17-.43.11-.13.26-.17.41-.17s.3.06.43.17c.13.11.17.26.17.43s-.06.3-.17.43c-.11.13-.26.17-.43.17s-.3-.06-.41-.17c-.11-.11-.17-.26-.17-.43Zm1.13,1.11v3.41h-1.08v-3.41h1.08Zm5.14,0v.72h-.48c.11.19.17.39.17.57,0,.26-.09.52-.3.74-.2.22-.48.35-.87.41-.39.06-.61.07-.67.11-.06.04-.07.09-.07.15s.04.11.09.15c.06.04.33.07.8.11.46.04.8.17.96.37s.28.43.28.65c0,.37-.15.67-.46.85-.32.19-.76.3-1.35.3s-1.06-.09-1.35-.28c-.3-.19-.46-.43-.46-.72s.3-.7.91-.87c-.28-.07-.41-.22-.41-.45s.2-.43.63-.52c-.28-.06-.5-.17-.69-.37-.19-.2-.28-.43-.28-.69s.13-.61.39-.87c.26-.26.65-.37,1.13-.37h2.04Zm-1.85,4.49c.22,0,.41-.04.56-.13.15-.09.22-.19.22-.3,0-.26-.28-.37-.83-.37s-.44.04-.59.11c-.15.07-.22.17-.22.3,0,.26.3.41.87.41v-.02Zm-.09-3.86c-.17,0-.32.06-.44.19-.13.13-.19.26-.19.44s.06.32.19.43c.13.11.26.19.44.19s.32-.06.43-.19c.11-.13.19-.28.19-.46s-.06-.3-.17-.41c-.11-.11-.26-.17-.45-.17v-.02Zm4.3-.63v.48c.32-.37.69-.56,1.11-.56s.65.11.89.33c.24.22.35.56.35.98v2.17h-1.08v-2.08c0-.46-.19-.69-.54-.69s-.5.19-.74.56v2.21h-1.08v-3.41h1.08Zm10.64.8h1.08c-.28.67-.63,1.17-1.02,1.52l1.02,1.11h-1.54l-.37-.41c-.48.32-1.02.46-1.59.46s-.83-.13-1.15-.39c-.32-.26-.46-.57-.46-.95,0-.57.37-1.04,1.13-1.43-.32-.43-.46-.8-.46-1.13s.15-.69.45-.93c.3-.24.67-.37,1.11-.37s.78.11,1.06.33c.28.22.41.52.41.87s-.32.93-.95,1.3l.69.8c.22-.22.41-.48.57-.8h.04Zm-1.41,1.58l-.89-1c-.35.22-.52.44-.52.69s.06.3.19.43c.13.13.28.17.45.17s.5-.09.78-.28Zm-.41-2.17c.33-.2.5-.41.5-.63s-.04-.22-.13-.3c-.09-.07-.2-.11-.33-.11s-.24.04-.33.11c-.09.07-.13.17-.13.28,0,.19.15.43.43.67v-.02Zm7.2-1.84h2.19c.52,0,.93.13,1.22.37.3.26.44.56.44.89s-.22.78-.69,1c.35.09.61.26.8.48.19.22.28.5.28.82,0,.44-.15.8-.44,1.08-.3.28-.74.41-1.34.41h-2.47v-5.06.02Zm1.26.93v1.08h.67c.2,0,.35-.06.48-.15.13-.09.17-.24.17-.39s-.06-.28-.17-.39c-.11-.11-.28-.15-.48-.15h-.67Zm0,2v1.19h.7c.33,0,.57-.06.72-.15.15-.09.22-.26.22-.48s-.07-.32-.2-.43c-.13-.11-.33-.15-.56-.15h-.89v.02Zm6.9,2.13v-.48c-.31.37-.69.56-1.11.56s-.67-.11-.91-.35c-.24-.24-.35-.54-.35-.95v-2.19h1.08v2.11c0,.43.18.65.54.65s.37-.07.52-.24c.15-.17.22-.28.22-.35v-2.17h1.08v3.41h-1.08.02Zm2.67-4.54c0-.17.06-.3.17-.43.11-.13.26-.17.41-.17s.3.06.43.17c.13.11.17.26.17.43s-.06.3-.17.43c-.11.13-.26.17-.43.17s-.3-.06-.41-.17c-.11-.11-.17-.26-.17-.43Zm1.13,1.11v3.41h-1.07v-3.41h1.07Zm2.76-1.63v5.06h-1.08v-5.06h1.08Zm5.08,0v5.06h-1.08v-.28c-.28.22-.59.33-.95.33s-.83-.17-1.15-.5c-.3-.33-.46-.76-.46-1.28s.15-.95.46-1.28c.31-.33.7-.5,1.19-.5s.59.07.89.22v-1.78h1.1Zm-1.08,4.12v-1.63c-.2-.13-.39-.2-.59-.2s-.48.09-.63.28c-.15.19-.22.44-.22.8s.07.56.22.76c.15.2.35.28.59.28s.43-.09.63-.28Z"/>
            </svg>
        </a>
        <div class="menu-wrapper h-full lg:p-[30px] lg:absolute lg:left-0 lg:top-full lg:bg-mine-shaft-900 lg:w-full lg:h-auto lg:max-h-[calc(100dvh-90px)] lg:scrollbar lg:scrollbar-track-black/25 lg:scrollbar-thumb-black/50 lg:scrollbar-w-[5px] lg:overflow-x-hidden lg:overflow-y-auto lg:hidden lg:[&.is-active]:block">
            <ul class="menu h-full flex items-center relative lg:flex-col lg:items-start lg:h-auto">
                <?php $list = [
                    ['url' => 'index.php', 'title' => 'Home'],
                    ['url' => 'page-about.php', 'title' => 'About Us'],
                    ['url' => 'page-products.php', 'title' => 'Products', 
                        'submenu' => [
                            ['url' => 'page-product-detail.php', 'title' => 'Grandstand', 'image' => '../assets/image/menu/7.jpg'],
                            ['url' => 'page-product-detail.php#1', 'title' => 'Telescobic', 'image' => '../assets/image/menu/8.jpg'],
                            ['url' => 'page-product-detail.php#2', 'title' => 'Stadiums', 'image' => '../assets/image/menu/9.jpg'],
                            ['url' => 'page-product-detail.php#3', 'title' => 'Mobile Tribun', 'image' => '../assets/image/menu/10.jpg'],
                            ['url' => 'page-product-detail.php#4', 'title' => 'Roofs', 'image' => '../assets/image/menu/11.jpg'],
                            ['url' => 'page-product-detail.php#5', 'title' => 'Seating', 'image' => '../assets/image/menu/12.jpg'],
                            ['url' => 'page-product-detail.php#6', 'title' => 'Stages-Platforms', 'image' => '../assets/image/menu/13.jpg'],
                            ['url' => 'page-product-detail.php#7', 'title' => 'Living Spaces', 'image' => '../assets/image/menu/14.jpg'],
                        ]
                    ],
                    ['url' => 'javascript:void(0)', 'title' => 'Services',
                        'submenu' => [
                            ['url' => 'page-service-detail.php', 'title' => 'Design & Project', 'image' => '../assets/image/menu/3.jpg'],
                            ['url' => 'page-service-detail.php#1', 'title' => 'Installation', 'image' => '../assets/image/menu/4.jpg'],
                            ['url' => 'page-service-detail.php#2', 'title' => 'Renovation', 'image' => '../assets/image/menu/5.jpg'],
                            ['url' => 'page-service-detail.php#3', 'title' => 'Maintanance', 'image' => '../assets/image/menu/6.jpg'],
                        ]
                    ],
                    ['url' => 'page-news.php', 'title' => 'News',
                        'submenu' => [
                            ['url' => 'page-news.php#1', 'title' => 'Company News', 'image' => '../assets/image/menu/1.jpg'],
                            ['url' => 'page-news.php#2', 'title' => 'Blog', 'image' => '../assets/image/menu/2.jpg'],
                        ]
                    ],
                    ['url' => 'page-projects.php', 'title' => 'References'],
                ]; ?>
                
                <?php foreach($list as $key => $item): ?>
                <li class="li group h-full<?= $item['url'] == $url ? ' is-active' : ''; ?> lg:[&:not(:last-child)]:border-0 lg:[&:not(:last-child)]:border-b-[1px] lg:[&:not(:last-child)]:border-solid lg:[&:not(:last-child)]:border-white/10 lg:w-full lg:relative">
                    <a href="<?= $item['url']; ?>" class="flex items-center gap-[7.5px] h-full text-white/70 group-hover:text-white group-[&.is-active]:text-white duration-350 px-[22.5px] lg:px-0 lg:py-[20px]">
                        <div class="text text-[18px]"><?= $item['title']; ?></div>
                        <?php if(isset($item['submenu'])): ?>
                        <div class="icon icon-chevron-bottom-2 text-[10px] h-[8px] block leading-none duration-350 transition-transform group-hover:translate-y-[2px] group-hover:rotate-180 lg:hidden"></div>
                        <?php endif; ?>
                    </a>
                    <?php if(isset($item['submenu'])): ?>
                    <div class="submenu-trigger peer hidden lg:flex absolute right-0 top-[17.5px] w-[30px] aspect-square items-center justify-center leading-none text-white text-[20px] duration-350 after:absolute after:left-[50%] after:top-[50%] after:translate-x-[-50%] after:translate-y-[-50%] after:aspect-square after:w-[200%] before-full before:rounded-[12px] before:bg-black/33 [&.is-active]:before:rotate-45 [&.is-active]:before:bg-sun-500 [&.is-active]:text-mine-shaft-900 cursor-pointer"><span class="block relative z-2">+</span></div>
                    <ul class="submenu bg-black/50 min-xl:group-[&.is-fixed]/header:bg-black/75 lg:bg-black/10 p-[30px] sm:p-[20px] grid grid-cols-2 sm:grid-cols-1 gap-[15px] absolute top-full left-0 w-full rounded-[20px] backdrop-blur-xl after-full after:pointer-events-none after:border-[1px] after:border-white after:border-solid after:bg-transparent after:rounded-[20px] after:[mask-image:linear-gradient(0deg,transparent,black)] after:opacity-40 duration-350 opacity-0 pointer-events-none invisible translate-y-[15px] group-hover:opacity-100 group-hover:pointer-events-auto group-hover:visible group-hover:translate-y-0 group-hover:delay-250 lg:opacity-100 lg:translate-y-0 lg:visible lg:pointer-events-auto lg:relative lg:top-0 lg:left-0 lg:backdrop-blur-none lg:after:opacity-15 lg:mb-[30px] lg:hidden lg:peer-[&.is-active]:grid">
                        <?php foreach($item['submenu'] as $subkey => $subitem): ?>
                        <li class="subli group/subli<?= $subitem['url'] == $url ? ' is-active' : ''; ?>">
                            <a href="<?= $subitem['url']; ?>" class="grid grid-cols-[minmax(0,64fr)_minmax(0,41fr)] rounded-[12px] bg-black/10 relative before-full before:rounded-[12px] before:border-solid before:border-[1px] before:border-white/14 group-hover/subli:before:border-sun-500 group-[&.is-active]/subli:before:border-sun-500">
                                <div class="text p-[30px] sm:p-[20px] text-white/70 duration-350 group-hover/subli:text-white group-[&.is-active]/subli:text-white"><?= $subitem['title']; ?></div>
                                <div class="image overflow-hidden isolate rounded-[12px] self-stretch relative"><img class="full-cover absolute left-0 top-0 duration-350 group-hover/subli:scale-105" src="<?= $subitem['image']; ?>" alt="" loading="lazy"></div>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <a href="page-contact.php" class="button group/button w-full mt-[15px] h-[48px] rounded-full border-solid border-[1.5px] border-white/20 hidden lg:flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:border-white">
                <div class="text relative z-2 duration-350 whitespace-nowrap text-white text-[18px]">Contact Us</div>
            </a>
        </div>
        <div class="tools-wrapper flex items-center gap-[20px] xs:gap-[15px] h-full">
            <a href="page-contact.php" class="button group/button h-[48px] rounded-full border-solid border-[1.5px] border-white/20 flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:border-white lg:hidden">
                <div class="text relative z-2 duration-350 whitespace-nowrap text-white text-[18px]">Contact Us</div>
            </a>
            <div class="language group/lang relative h-full flex items-center">
                <div class="current cursor-pointer h-[48px] rounded-full border-solid border-[1.5px] border-white/20 flex items-center justify-center gap-[7.5px] px-[15px] duration-350 min-lg:group-hover/lang:border-white lg:group-[&.is-active]/lang:border-white text-white/80 min-lg:group-hover/lang:text-white lg:group-[&.is-active]/lang:text-white">
                    <img class="w-[24px] aspect-square block object-cover object-center" src="../assets/image/static/en.png" alt="" loading="lazy">
                    <div class="text whitespace-nowrap">EN</div>
                    <div class="icon icon-chevron-bottom-2 text-[10px] h-[8px] block leading-none duration-350 transition-transform min-lg:group-hover/lang:translate-y-[2px] min-lg:group-hover/lang:rotate-180 sm:hidden lg:group-[&.is-active]/lang:translate-y-[2px] lg:group-[&.is-active]/lang:rotate-180"></div>
                </div>
                <ul class="options bg-black/50 group-[&.is-fixed]/header:bg-black/75 p-[20px] sm:p-[15px] grid grid-cols-2 gap-[10px] sm:gap-[5px] absolute top-full left-[50%] translate-x-[-50%] w-max rounded-[20px] backdrop-blur-xl after-full after:pointer-events-none after:border-[1px] after:border-white after:border-solid after:bg-transparent after:rounded-[20px] after:[mask-image:linear-gradient(0deg,transparent,black)] after:opacity-40 duration-350 opacity-0 pointer-events-none invisible translate-y-[15px] min-lg:group-hover/lang:opacity-100 min-lg:group-hover/lang:pointer-events-auto min-lg:group-hover/lang:visible min-lg:group-hover/lang:translate-y-0 min-lg:group-hover/lang:delay-250 lg:opacity-100 lg:pointer-events-auto lg:visible lg:translate-y-0 lg:!delay-250 lg:hidden lg:group-[&.is-active]/lang:grid">
                    <?php $list = [
                        ['title' => 'TR', 'image' => '../assets/image/static/tr.png'],
                        ['title' => 'EN', 'image' => '../assets/image/static/en.png'],
                        ['title' => 'AR', 'image' => '../assets/image/static/ar.png'],
                        ['title' => 'RU', 'image' => '../assets/image/static/ru.png'],
                        ['title' => 'ES', 'image' => '../assets/image/static/es.png'],
                        ['title' => 'FR', 'image' => '../assets/image/static/fr.png'],
                    ]; ?>
                    
                    <?php foreach($list as $key => $item): ?>
                    <li class="option group/option<?= $subitem['url'] == $url ? ' is-active' : ''; ?>">
                        <a href="" class="flex items-center gap-[10px] rounded-[12px] bg-black/10 px-[12.5px] py-[10px] sm:px-[10px] sm:py-[7.5px] relative before-full before:rounded-[12px] before:border-solid before:border-[1px] before:border-white/14 group-hover/option:before:border-sun-500 group-[&.is-active]/option:before:border-sun-500">
                            <div class="image w-[20px] aspect-square shrink-0"><img class="full-cover" src="<?= $item['image']; ?>" alt="" loading="lazy"></div>
                            <div class="text text-white/70 duration-350 group-hover/option:text-white group-[&.is-active]/option:text-white sm:text-[14px]"><?= $item['title']; ?></div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="mobile-menu-trigger cursor-pointer group/mobile h-[48px] aspect-square hidden lg:flex items-center justify-center relative duration-350 rounded-[20px] border-solid p-[12.5px] border-[1.5px] border-white/20 [&.is-active]:border-white hover:border-white">
                <svg class="w-full fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 318.6 222.99">
                    <path class="duration-350 [transform-box:fill-box] origin-center group-[&.is-active]/mobile:-rotate-45 group-[&.is-active]/mobile:translate-y-[310%]" d="m159.33,0C205.74,0,252.15,0,298.55.02c2.49,0,5.02,0,7.45.44,7.81,1.42,12.67,7.44,12.6,15.34-.07,7.79-4.8,13.61-12.47,15.08-2.06.4-4.22.46-6.33.46-93.69.02-187.37.02-281.06.01-10.64,0-16.3-3.74-18.26-11.91C-1.72,10.25,3.71,1.91,13.03.38,15.35,0,17.75.02,20.12.01,66.52,0,112.93,0,159.33,0Z"/>
                    <path class="duration-350 [transform-box:fill-box] origin-center group-[&.is-active]/mobile:scale-x-0" d="m159.3,95.81c46.03,0,92.06,0,138.1,0,1.75,0,3.49-.03,5.24.05,9.85.43,16.02,6.52,15.97,15.72-.06,9.2-6.24,15.16-16.15,15.56-.87.04-1.75.03-2.62.03-93.69,0-187.37,0-281.06,0-10.66,0-16.31-3.72-18.28-11.88-2.22-9.19,3.19-17.55,12.5-19.1,2.32-.39,4.72-.36,7.09-.37,46.41-.02,92.81-.01,139.22-.01Z"/>
                    <path class="duration-350 [transform-box:fill-box] origin-center group-[&.is-active]/mobile:rotate-45 group-[&.is-active]/mobile:-translate-y-[310%]" d="m159.08,222.99c-46.41,0-92.81,0-139.22-.02-2.49,0-5.02-.02-7.45-.48C4.77,221.03.04,215.14.01,207.37c-.02-7.78,4.67-13.7,12.29-15.22,2.18-.43,4.46-.5,6.7-.5,93.56-.02,187.12-.02,280.68,0,1.99,0,4.01.03,5.96.36,8.02,1.35,13.03,7.39,12.96,15.43-.07,7.93-4.97,13.81-12.84,15.14-2.44.41-4.97.39-7.46.39-46.41.02-92.81.02-139.22.02Z"/>
                </svg>
            </div>
        </div>
    </div>
</header>

<penta-yazilim class="block">