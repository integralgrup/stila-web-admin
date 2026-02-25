@php
    use Illuminate\Support\Str;
@endphp
@extends('layouts.main')

@section('content')
    <main class="main-field relative">

        <section class="hero-field relative h-screen sm:h-auto overflow-hidden isolate bg-black">
            <div class="hero-carousel swiper h-full">
                <div class="swiper-wrapper">
                    <?php for( $i = 1; $i <= 5; $i++ ): ?>
                    <div class="swiper-slide group/slide !h-auto self-stretch !flex">
                        <div class="slide relative w-full overflow-hidden isolate overflow-fix">
                            <div class="background absolute-full after-full after:bg-gradient-to-r after:from-black/75 after:translate-z-0 before-full before:z-2 before:!h-[40%] before:bg-gradient-to-b before:from-black/50 before:translate-z-0">
                                <img class="full-cover" src="../assets/image/photo/<?= $i; ?>.jpg" alt="" loading="lazy" data-swiper-parallax-x="50%" data-swiper-parallax-scale="2">
                                <!-- Video örneği -->
                                <!-- <video class="full-cover" autoplay loop muted playsinline><source src="../assets/video/" type="video/mp4"></video>-->
                            </div>
                            <div class="content wrapper max-w-[1440px] mx-auto w-full h-full px-[30px] relative z-5 py-[110px] lg:py-[90px] sm:py-[150px] flex flex-col justify-center">
                                <div class="inner relative pl-[40px] lg:pl-[30px] sm:pl-[20px]">
                                    <div class="line w-[1px] h-full absolute left-0 top-0 bg-white/20 pointer-events-none opacity-0 translate-y-[30px] scale-90 duration-600 group-[&.swiper-slide-active]/slide:pointer-events-auto group-[&.swiper-slide-active]/slide:opacity-100 group-[&.swiper-slide-active]/slide:translate-y-0 group-[&.swiper-slide-active]/slide:scale-100 group-[&.swiper-slide-active]/slide:delay-[1150ms]"><div class="fill relative w-[3px] origin-top bg-sun-500 h-0"></div></div>
                                    <!-- .text-editor içerisindeki style attribute değerleri frontendi tasarıma benzetmek adına eklenmiştir, backend aşamasında silinerek panel editöründen tanımlanmalıdır. -->
                                    <div class="text-editor !max-w-[550px] [&_*]:!text-white pointer-events-none opacity-0 translate-x-[30px] scale-90 duration-600 group-[&.swiper-slide-active]/slide:pointer-events-auto group-[&.swiper-slide-active]/slide:opacity-100 group-[&.swiper-slide-active]/slide:translate-x-0 group-[&.swiper-slide-active]/slide:scale-100 group-[&.swiper-slide-active]/slide:delay-[1000ms]">
                                        <?php if($i % 2 == 0): ?>
                                        <h1><span style="font-weight:200;">Exceptional service</span> <strong>Customized solutions</strong></h1>
                                        <?php else: ?>
                                        <h1><span style="font-weight:200;">Exceptional service</span></strong></h1>
                                        <?php endif; ?>
                                        <p>Integral has an annual manufacturing capacity 500,000 units for producing tribunes.</p>
                                    </div>

                                    <div class="button-wrapper mt-[40px] sm:mt-[30px] pointer-events-none opacity-0 translate-x-[30px] scale-90 duration-600 group-[&.swiper-slide-active]/slide:pointer-events-auto group-[&.swiper-slide-active]/slide:opacity-100 group-[&.swiper-slide-active]/slide:translate-x-0 group-[&.swiper-slide-active]/slide:scale-100 group-[&.swiper-slide-active]/slide:delay-[1300ms]">
                                        <a href="" class="button group/button h-[52px] w-fit rounded-full bg-white flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-sun-500">
                                            <div class="text relative z-2 duration-350 whitespace-nowrap text-black font-medium text-[18px] lg:text-[16px] group-hover/button:text-white">Discover Products</div>
                                        </a>
                                    </div>
                                    <div class="video-button-wrapper absolute right-0 top-[50%] translate-y-[-50%] pointer-events-none opacity-0 translate-x-[30px] scale-90 duration-600 group-[&.swiper-slide-active]/slide:pointer-events-auto group-[&.swiper-slide-active]/slide:opacity-100 group-[&.swiper-slide-active]/slide:translate-x-0 group-[&.swiper-slide-active]/slide:scale-100 group-[&.swiper-slide-active]/slide:delay-[1300ms] sm:top-[calc(100%+75px)] sm:translate-y-[-25%]">
                                        <a href="https://www.youtube.com/watch?v=RDm6yuvoifM" class="hero-video block w-[60px] aspect-square rounded-full bg-saffron-400 pointer-events-auto hover:scale-125 duration-450 ease-kagitmiadam after-full after:rounded-full after:bg-sun-500/50 after:pointer-events-none after:animate-ripple2-first before-full before:rounded-full before:bg-sun-500/50 before:pointer-events-none before:animate-ripple2-second sm:top-auto sm:bottom-[30px] sm:translate-y-0" data-fancybox><div class="triangle w-[14px] h-[16px] bg-white [clip-path:polygon(0%_0%,100%_50%,0%_100%)] absolute left-[50%] top-[50%] translate-x-[-50%] translate-y-[-50%] z-2"></div></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            <div class="hero-tools absolute-full z-10 pointer-events-none">
                <div class="wrapper max-w-[1440px] mx-auto w-full h-full px-[30px]">
                    <div class="inner relative h-full w-full">
                        <div class="hero-navigation-wrapper absolute bottom-[30px] left-0 flex items-center gap-[60px]">
                            <div class="hero-thumbs pointer-events-auto flex items-center gap-[35px] sm:hidden">
                                <!-- Burada slide adeti kadar numara olmalı -->
                                <?php for( $i = 1; $i <= 5; $i++ ): ?>
                                <div class="item group flex items-center gap-[7.5px] cursor-pointer [&.is-active]:pointer-events-none<?= $i==1 ? ' is-active' : ''; ?>">
                                    <div class="line w-[1px] self-stretch bg-sun-500 shrink-0 scale-y-0 group-[&.is-active]:scale-y-100 duration-350"></div>
                                    <div class="text leading-none text-[18px] text-white/50 duration-350 group-[&.is-active]:font-bold group-hover:text-white group-[&.is-active]:text-white">0<?= $i; ?></div>
                                </div>
                                <?php endfor; ?>
                            </div>
                            <div class="hero-navigation pointer-events-auto h-[52px] rounded-full border-[1px] border-solid border-white/30 bg-white/12 backdrop-blur-xl flex items-center">
                                <div class="hero-prev group duration-350 cursor-pointer h-full px-[20px] flex-center relative before-full before:rounded-tl-full before:rounded-bl-full before:bg-sun-500 before:[mask-image:linear-gradient(90deg,black,transparent)] before:opacity-0 hover:before:opacity-50 [&.swiper-button-disabled]:opacity-25 [&.swiper-button-disabled]:pointer-events-none"><div class="icon icon-arrow-left relative z-2 text-[17px] h-[17px] block leading-none duration-350 text-white group-hover:translate-x-[-2.5px]"></div></div>
                                <div class="split shrink-0 h-[18px] w-[1px] bg-white/30"></div>
                                <div class="hero-next group duration-350 cursor-pointer h-full px-[20px] flex-center relative before-full before:rounded-tr-full before:rounded-br-full before:bg-sun-500 before:[mask-image:linear-gradient(270deg,black,transparent)] before:opacity-0 hover:before:opacity-50 [&.swiper-button-disabled]:opacity-25 [&.swiper-button-disabled]:pointer-events-none"><div class="icon icon-arrow-right relative z-2 text-[17px] h-[17px] block leading-none duration-350 text-white group-hover:translate-x-[2.5px]"></div></div>
                            </div>
                        </div>

                        <div class="hero-scroll pointer-events-auto cursor-pointer group absolute right-0 bottom-0 rounded-tl-full rounded-tr-full p-[40px] bg-black/10 flex flex-col items-center gap-[20px] after-full after:bg-sun-500 after:rounded-tl-full after:rounded-tr-full after:[mask-image:linear-gradient(0deg,transparent,black)] after:opacity-0 hover:after:opacity-50 sm:hidden">
                            <div class="title text-white tracking-[0.07em] relative z-2">Scroll</div>
                            <div class="arrow relative grid gap-[5px] z-2">
                                <div class="head absolute left-0 bottom-[calc(100%+5px)] opacity-0 h-[16px] w-[18px] bg-white/30 duration-350 transition-colors group-hover:bg-white/66 [clip-path:polygon(0%_0%,100%_0%,50%_100%)]"></div>
                                <div class="head h-[16px] w-[18px] bg-white/30 duration-350 transition-colors group-hover:bg-white/66 [clip-path:polygon(0%_0%,100%_0%,50%_100%)]"></div>
                                <div class="head h-[16px] w-[18px] bg-white/30 duration-350 transition-colors group-hover:bg-white/66 [clip-path:polygon(0%_0%,100%_0%,50%_100%)]"></div>
                                <div class="head h-[16px] w-[18px] bg-white/30 duration-350 transition-colors group-hover:bg-white/66 [clip-path:polygon(0%_0%,100%_0%,50%_100%)]"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-field relative overflow-hidden isolate py-[90px] xl:py-[80px] lg:py-[60px] md:py-[50px] sm:py-[40px]">
            <img class="shape pointer-events-none -z-10 w-[15%] max-w-[270px] h-auto block absolute left-0 top-[50%] translate-y-[-50%]" src="../assets/image/static/shape-1.png" alt="" loading="lazy">
            <img class="shape pointer-events-none -z-10 w-[40%] max-w-[787px] h-auto block absolute right-0 top-0 translate-y-[10%]" src="../assets/image/static/shape-2.png" alt="" loading="lazy">
            <div class="wrapper max-w-[1440px] mx-auto w-full px-[30px] relative z-2 grid grid-cols-2 sm:grid-cols-1 items-center gap-[120px] 2xl:gap-[100px] xl:gap-[80px] lg:gap-[60px] md:gap-[50px] sm:gap-[40px] xs:gap-[30px]">
                <div class="text-wrapper relative">
                    <div class="shape w-[300px] absolute left-0 top-0 -z-10 bg-gradient-to-br from-sun-500/5 rounded-full aspect-square translate-x-[-33%] translate-y-[-25%]"></div>
                    <!-- .text-editor içerisindeki style attribute değerleri frontendi tasarıma benzetmek adına eklenmiştir, backend aşamasında silinerek panel editöründen tanımlanmalıdır. -->
                    <small class="text-black/25 font-bold mb-[15px] srl block">ABOUT US</small>
                    <div class="text-editor !max-w-none srl">
                        <h2>The Ultimate Grandstand <br><strong><span style="color:#fab209">Solutions with Stila Structure</span></strong></h2>
                    </div>
                    <div class="text-editor !max-w-none mt-[30px] ml-[60px] lg:ml-0 srl">
                        <p>Integral is a grandstand specialist that has been producing different types of tribunes since 1994. The company has a factory covering an area of 5,000 m2 and has around 50 trained workers. Integral has an annual manufacturing capacity of 500,000 units for producing tribunes.</p>
                    </div>
                    <a href="" class="button mt-[30px] ml-[60px] lg:ml-0 group/button h-[52px] w-fit rounded-full bg-black flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-sun-500 srl">
                        <div class="text relative z-2 duration-350 whitespace-nowrap text-white font-medium text-[18px] lg:text-[16px]">About Us</div>
                    </a>
                </div>
                <div class="image-wrapper my-[30px] relative">
                    <div class="image aspect-[31/20] overflow-hidden isolate rounded-[20px]"><img class="full-cover" src="../assets/image/photo/6.jpg" alt="" loading="lazy"></div>
                    <div class="boxes absolute-full lg:!relative lg:!h-auto lg:grid lg:grid-cols-3 lg:gap-[15px] lg:mt-[30px]">
                        <div class="box absolute left-0 top-0 translate-x-[-33%] translate-y-[-25%] text-white text-center max-w-[200px] w-full p-[36px] backdrop-blur-xl rounded-[16px] bg-gradient-to-b from-[#FDC631] to-[#AB7100]/6 after-full after:rounded-[16px] after:border-solid after:border-[1px] after:border-sun-500 after:[mask-image:linear-gradient(90deg,black,transparent)] lg:!relative lg:top-auto lg:right-auto lg:left-auto lg:bottom-auto lg:translate-x-0 lg:translate-y-0 lg:p-[15px] lg:bg-sun-500 lg:flex lg:flex-col lg:items-center lg:justify-center">
                            <div class="value text-[42px] xl:text-[36px] lg:text-[28px] md:text-[24px] sm:text-[20px] font-bold leading-none">100+</div>
                            <div class="title text-[18px] lg:text-[16px] xs:text-[14px] leading-tight mt-[10px]">Project</div>
                        </div>

                        <div class="box absolute right-0 top-0 translate-x-[33%] translate-y-[50%] text-white text-center max-w-[200px] w-full p-[36px] backdrop-blur-xl rounded-[16px] bg-gradient-to-b from-[#FDC631] to-[#AB7100]/6 after-full after:rounded-[16px] after:border-solid after:border-[1px] after:border-sun-500 after:[mask-image:linear-gradient(90deg,black,transparent)] lg:!relative lg:top-auto lg:right-auto lg:left-auto lg:bottom-auto lg:translate-x-0 lg:translate-y-0 lg:p-[15px] lg:bg-sun-500 lg:flex lg:flex-col lg:items-center lg:justify-center">
                            <div class="value text-[42px] xl:text-[36px] lg:text-[28px] md:text-[24px] sm:text-[20px] font-bold leading-none">5,000</div>
                            <div class="title text-[18px] lg:text-[16px] xs:text-[14px] leading-tight mt-[10px]">m2 Factory Area</div>
                        </div>

                        <div class="box absolute left-[50%] top-full translate-x-[-50%] translate-y-[-50%] text-white text-center max-w-[200px] w-full p-[36px] backdrop-blur-xl rounded-[16px] bg-gradient-to-b from-[#FDC631] to-[#AB7100]/6 after-full after:rounded-[16px] after:border-solid after:border-[1px] after:border-sun-500 after:[mask-image:linear-gradient(90deg,black,transparent)] lg:!relative lg:top-auto lg:right-auto lg:left-auto lg:bottom-auto lg:translate-x-0 lg:translate-y-0 lg:p-[15px] lg:bg-sun-500 lg:flex lg:flex-col lg:items-center lg:justify-center">
                            <div class="value text-[42px] xl:text-[36px] lg:text-[28px] md:text-[24px] sm:text-[20px] font-bold leading-none">30+</div>
                            <div class="title text-[18px] lg:text-[16px] xs:text-[14px] leading-tight mt-[10px]">Year Experience</div>
                        </div>
                    </div>
                </div>
                <div class="carousel-wrapper col-span-2 sm:col-span-1">
                    <div class="text-editor !max-w-none srt6 mb-[45px] lg:mb-[30px]">
                        <!-- .text-editor içerisindeki style attribute değerleri frontendi tasarıma benzetmek adına eklenmiştir, backend aşamasında silinerek panel editöründen tanımlanmalıdır. -->
                        <h3 style="text-align:center;"><strong>Our Certificates</strong></h3>
                    </div>
                    <div class="logo-carousel swiper animate-carousel !overflow-visible">
                        <div class="swiper-wrapper">
                            <?php for( $i = 1; $i <= 5; $i++ ): ?>
                            <div class="swiper-slide">
                                <a href="javascript:void(0)" class="flex items-center justify-center group"><img class="full-contain max-h-[55px] max-w-[175px] grayscale opacity-35 duration-450 group-hover:opacity-100 group-hover:grayscale-0 group-hover:scale-110" src="../assets/image/logo/<?= $i; ?>.png" alt="" loading="lazy"></a>
                            </div>
                            <?php endfor; ?>

                            <?php for( $i = 1; $i <= 5; $i++ ): ?>
                            <div class="swiper-slide">
                                <a href="javascript:void(0)" class="flex items-center justify-center group"><img class="full-contain max-h-[55px] max-w-[175px] grayscale opacity-35 duration-450 group-hover:opacity-100 group-hover:grayscale-0 group-hover:scale-110" src="../assets/image/logo/<?= $i; ?>.png" alt="" loading="lazy"></a>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="product-categories-field relative overflow-hidden isolate mb-[90px] xl:mb-[80px] lg:mb-[60px] md:mb-[50px] sm:mb-[40px]">        
            <img class="shape pointer-events-none z-2 w-[50%] xl:w-[35%] max-w-[808px] h-auto block absolute right-0 bottom-0" src="../assets/image/static/shape-5.png" alt="" loading="lazy">
            <img class="shape pointer-events-none z-2 w-[50%] xl:w-[35%] max-w-[778px] h-auto block absolute left-0 bottom-0" src="../assets/image/static/shape-6.png" alt="" loading="lazy">
            <div class="background bg-cod-gray-950 absolute bottom-0 left-0 w-full h-[calc(100%-100px)] after-full after:bg-gradient-to-t after:from-lightning-yellow-400/1"></div>
            <div class="wrapper max-w-[1440px] mx-auto w-full px-[30px]">
                <div class="heading-banner srb1">
                    <div class="inner relative overflow-hidden isolate bg-lightning-yellow-400 rounded-[20px] grid grid-cols-2 items-center px-[120px] 2xl:px-[100px] xl:px-[80px] lg:px-[60px] md:px-[50px] py-[60px] md:py-[45px] sm:p-[30px] shadow-[0_10px_120px_-15px_rgba(252,186,3,0.25)] md:grid-cols-1 md:gap-[15px]">
                        <img class="absolute left-0 bottom-0 block w-[25%] h-auto pointer-events-none" src="../assets/image/static/shape-4.png" alt="" loading="lazy">
                        <div class="text-editor sm:text-center !max-w-none [&_*]:leading-normal [&_*]:!text-white md:mx-auto">
                            <h2><strong>Product Categories</strong></h2>
                        </div>
                        <div class="split absolute left-[50%] translate-x-[-50%] top-[50%] translate-y-[-50%] h-[45px] w-[1px] bg-white/60 md:relative md:w-[30px] md:h-[1px] md:translate-x-0 md:left-0 md:top-0 md:translate-y-0 md:mx-auto"></div>
                        <div class="text-editor sm:text-center !max-w-[500px] mr-0 ml-auto [&_*]:leading-normal [&_*]:!text-white md:mx-auto">
                            <p>Experience seamless service and top-quality products <br>with us - Your trusted partner for grandstand solutions.</p>
                        </div>
                        <a href="" class="button group/button h-[52px] w-fit rounded-full bg-black hidden sm:flex mx-auto items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-white srl">
                            <div class="text relative z-2 duration-350 whitespace-nowrap text-white font-medium text-[18px] lg:text-[16px] group-hover/button:text-black">All Products</div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="wrapper max-w-[1540px] mx-auto w-full px-[30px]">
                <div class="content-wrapper relative grid grid-cols-[minmax(0,275px)_minmax(0,975px)_minmax(0,123px)] 2xl:grid-cols-[minmax(0,250px)_minmax(0,959px)_minmax(0,123px)] lg:grid-cols-[minmax(0,225px)_minmax(0,959px)] md:grid-cols-[minmax(0,200px)_minmax(0,959px)] sm:grid-cols-1 items-center gap-[45px] 2xl:gap-[30px] pt-[90px] xl:pt-[80px] lg:pt-[60px] md:pt-[50px] sm:pt-[40px] 2xl:pr-[80px] lg:!gap-y-0 sm:pr-0 sm:!gap-y-[30px] sm:pb-[40px]">
                    <div class="carousel-wrapper relative z-10">
                        <img class="absolute left-0 top-[50%] translate-y-[-45%] w-full h-auto translate-x-[-10%] scale-125 [mask-image:linear-gradient(90deg,black,black,transparent)] sm:hidden" src="../assets/image/static/shape-3.png" alt="" loading="lazy">
                        <div class="product-categories-names-carousel swiper-autoplay-on-viewport swiper !overflow-visible animate-carousel !h-[452px] [mask-image:linear-gradient(0deg,transparent,black,black,transparent)] sm:!h-auto">
                            <div class="swiper-wrapper">
                                <!-- bu alanın düzgün çalışabilmesi için değer en az 16 olmalı / eğer bu kadar içerik yoksa backend tarafında içerik diğer carouseller ile sayı oranı olarak eşit olacak şekilde duplicate edilebilir / yani diğer slidelarda 8 tane varsa burada ki sayı 16ü geçecek şekilde 8nin katları(16 24 32 ...) olmalıdır / bu durum tasarımdan kaynaklıdır -->
                                <?php $list = [ 'GRANDSTAND', 'TELESCOBIC', 'STADIUMS', 'MOBILE TRIBUN', 'ROOFS', 'SEATING', 'STAGES-PLATFORMS', 'LIVING SPACES', 'GRANDSTAND', 'TELESCOBIC', 'STADIUMS', 'MOBILE TRIBUN', 'ROOFS', 'SEATING', 'STAGES-PLATFORMS', 'LIVING SPACES' ]; ?>
                                <?php foreach($list as $key => $item): ?>
                                <div class="swiper-slide relative group !h-fit cursor-pointer">
                                    <div class="inner">
                                        <div class="title sm:text-center relative z-2 text-[26px] 2xl:text-[22px] lg:text-[20px] sm:text-[24px] leading-none font-medium text-white/35 duration-350 group-hover:text-white/66 origin-left group-[&.swiper-slide-active]:!text-saffron-400"><?= $item; ?></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-wrapper grid grid-cols-[minmax(0,720px)_minmax(0,193px)] md:grid-cols-1 items-center gap-[45px] lg:gap-[30px] md:gap-[60px]">
                        <div class="product-categories-image-carousel swiper w-full !overflow-visible z-6 relative">
                            <div class="swiper-wrapper">
                                <?php for( $k = 1; $k <= 2; $k++ ): ?>
                                <?php for( $i = 5; $i <= 12; $i++ ): ?>
                                <div class="swiper-slide group !opacity-100 z-0 [&.swiper-slide-prev]:z-6 [&.swiper-slide-active]:z-5 [&.swiper-slide-next]:z-4 [&.swiper-slide-next+.swiper-slide]:z-3 [&.swiper-slide-next+.swiper-slide+.swiper-slide]:z-2">
                                    <a href="" class="image shadow-[0_10px_60px_-15px_rgba(252,186,3,0.15)] pointer-events-none block aspect-[29/21] rounded-[18px] overflow-hidden isolate duration-1000 ease-manidar opacity-0 translate-y-[30%] scale-[0.7] group-[&.swiper-slide-active]:pointer-events-auto group-[&.swiper-slide-active]:opacity-100 group-[&.swiper-slide-active]:translate-y-0 group-[&.swiper-slide-active]:scale-100 group-[&.swiper-slide-next]:opacity-75 group-[&.swiper-slide-next]:scale-90 group-[&.swiper-slide-next]:translate-y-[10%] group-[&.swiper-slide-next+.swiper-slide]:opacity-50 group-[&.swiper-slide-next+.swiper-slide]:scale-[0.8] group-[&.swiper-slide-next+.swiper-slide]:translate-y-[20%] group-[&.swiper-slide-prev]:translate-y-[-10%] group-[&.swiper-slide-prev]:scale-110">
                                        <img class="full-cover duration-450 group-hover:scale-105" src="../assets/image/photo/<?= $i; ?>.jpg" alt="" loading="lazy">
                                    </a>
                                </div>
                                <?php endfor; ?>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="product-categories-text-carousel swiper w-full self-stretch md:self-auto !overflow-visible animate-carousel md:!h-auto">
                            <div class="swiper-wrapper">
                                <?php for( $i = 1; $i <= 16; $i++ ): ?>
                                <div class="swiper-slide">
                                    <div class="inner h-full flex-col flex justify-center relative after:absolute after:right-0 after:bottom-0 after:w-[15px] after:h-[16px] after:bg-white/5 after:[clip-path:polygon(100%_0%,100%_100%,0%_100%)]">
                                        <!-- .text-editor içerisindeki style attribute değerleri frontendi tasarıma benzetmek adına eklenmiştir, backend aşamasında silinerek panel editöründen tanımlanmalıdır. -->
                                        <div class="text-editor sm:text-center !max-w-none [&_*]:!text-white/75 editor-p:leading-normal editor-li:leading-normal">
                                            <p>Stila Structure stages and platforms are designed to provide a safe and durable solution for any event...</p>
                                        </div>
                                        <a href="" class="inline-block w-fit sm:mx-auto ease-manidar duration-600 [background-position:left_bottom] [background-size:0%_5%] [background-image:linear-gradient(90deg,rgba(250,178,9,1),rgba(250,178,9,0))] hover:[background-size:100%_5%] [background-repeat:no-repeat]">
                                            <div class="text text-white font-medium mt-[15px]">More Details</div>
                                        </a>
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-wrapper z-10 lg:!hidden">
                        <div class="product-categories-thumbs-carousel swiper w-full !overflow-visible animate-carousel relative">
                            <div class="swiper-wrapper">
                                <?php for( $k = 1; $k <= 2; $k++ ): ?>
                                <?php for( $i = 5; $i <= 12; $i++ ): ?>
                                <div class="swiper-slide group">
                                    <div class="image-wrapper p-[15px] relative before-full before:bg-gradient-to-t before:from-[#FFCB05]/12 before:rounded-[12px] before:border-solid before:border-[1px] before:border-[#353535] before:opacity-0 after-full after:rounded-[12px] after:border-solid after:border-[1px] after:border-sun-500 after:[mask-image:linear-gradient(0deg,black,transparent)] after:opacity-0 group-[&.swiper-slide-active]:after:opacity-100 group-[&.swiper-slide-active]:before:opacity-100">
                                        <div class="image pointer-events-none relative z-2 block aspect-[11/8] rounded-[6px] overflow-hidden isolate">
                                            <img class="full-cover duration-450 grayscale opacity-70 group-[&.swiper-slide-active]:grayscale-0 group-[&.swiper-slide-active]:opacity-100" src="../assets/image/photo/<?= $i; ?>.jpg" alt="" loading="lazy">
                                        </div>
                                    </div>
                                </div>
                                <?php endfor; ?>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <div class="product-categories-navigation z-20 h-[52px] rounded-full border-[1px] border-solid border-white/30 bg-white/12 backdrop-blur-xl flex items-center absolute left-full top-[50%] translate-y-[-50%] rotate-90 2xl:left-auto 2xl:right-[-30px] sm:relative sm:right-auto sm:top-auto sm:translate-y-0 sm:rotate-0 sm:mx-auto sm:!hidden">
                        <div class="product-categories-prev group duration-350 cursor-pointer h-full px-[20px] flex-center relative before-full before:rounded-tl-full before:rounded-bl-full before:bg-sun-500 before:[mask-image:linear-gradient(90deg,black,transparent)] before:opacity-0 hover:before:opacity-50 [&.swiper-button-disabled]:opacity-25 [&.swiper-button-disabled]:pointer-events-none"><div class="icon icon-arrow-left relative z-2 text-[17px] h-[17px] block leading-none duration-350 text-white group-hover:translate-x-[-2.5px]"></div></div>
                        <div class="split shrink-0 h-[18px] w-[1px] bg-white/30"></div>
                        <div class="product-categories-next group duration-350 cursor-pointer h-full px-[20px] flex-center relative before-full before:rounded-tr-full before:rounded-br-full before:bg-sun-500 before:[mask-image:linear-gradient(270deg,black,transparent)] before:opacity-0 hover:before:opacity-50 [&.swiper-button-disabled]:opacity-25 [&.swiper-button-disabled]:pointer-events-none"><div class="icon icon-arrow-right relative z-2 text-[17px] h-[17px] block leading-none duration-350 text-white group-hover:translate-x-[2.5px]"></div></div>
                    </div>
                </div>
                <div class="button-wrapper sm:hidden mt-[90px] 2xl:mt-[75px] xl:mt-[60px] lg:mt-[45px] pb-[90px] xl:pb-[80px] lg:pb-[60px] md:pb-[50px] sm:pb-[40px]">
                    <a href="" class="button mx-auto group/button h-[52px] w-fit rounded-full bg-white flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-sun-500 srb">
                        <div class="text relative z-2 duration-350 whitespace-nowrap text-black font-medium text-[18px] lg:text-[16px]">All Products</div>
                    </a>
                </div>
            </div>
        </section>

        <section class="featured-projects overflow-hidden isolate pb-[90px] xl:pb-[80px] lg:pb-[60px] md:pb-[50px] sm:pb-[40px]">
            <div class="wrapper max-w-[1440px] mx-auto w-full px-[30px]">
                <div class="heading-wrapper flex items-center justify-between sm:flex-col gap-[20px]">
                    <!-- .text-editor içerisindeki style attribute değerleri frontendi tasarıma benzetmek adına eklenmiştir, backend aşamasında silinerek panel editöründen tanımlanmalıdır. -->
                    <div class="text-editor !max-w-none srl3">
                        <h3><strong>Featured Projects</strong></h3>
                    </div>
                    <div class="navigation-wrapper flex items-center gap-[20px] srr2">
                        <div class="projects-navigation pointer-events-auto h-[52px] rounded-full border-[1px] border-solid border-black/10 bg-black/2 flex items-center">
                            <div class="featured-projects-prev group duration-350 cursor-pointer h-full px-[20px] flex-center relative before-full before:rounded-tl-full before:rounded-bl-full before:bg-sun-500 before:[mask-image:linear-gradient(90deg,black,transparent)] before:opacity-0 hover:before:opacity-50 [&.swiper-button-disabled]:opacity-25 [&.swiper-button-disabled]:pointer-events-none"><div class="icon icon-arrow-left relative z-2 text-[17px] h-[17px] block leading-none duration-350 text-black group-hover:translate-x-[-2.5px]"></div></div>
                            <div class="split shrink-0 h-[18px] w-[1px] bg-black/10"></div>
                            <div class="featured-projects-next group duration-350 cursor-pointer h-full px-[20px] flex-center relative before-full before:rounded-tr-full before:rounded-br-full before:bg-sun-500 before:[mask-image:linear-gradient(270deg,black,transparent)] before:opacity-0 hover:before:opacity-50 [&.swiper-button-disabled]:opacity-25 [&.swiper-button-disabled]:pointer-events-none"><div class="icon icon-arrow-right relative z-2 text-[17px] h-[17px] block leading-none duration-350 text-black group-hover:translate-x-[2.5px]"></div></div>
                        </div>
                        <a href="" class="button group/button h-[52px] w-fit rounded-full bg-black flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-sun-500 srl">
                            <div class="text relative z-2 duration-350 whitespace-nowrap text-white font-medium text-[18px] lg:text-[16px]">All Projects</div>
                        </a>
                    </div>
                </div>
                <div class="featured-projects-progressbar !relative !w-full !my-[60px] xl:!my-[45px] md:!my-[30px] !h-[2px] !bg-black/10 [&>.swiper-pagination-progressbar-fill]:!bg-sun-500"></div>
                <div class="featured-projects-carousel swiper swiper-autoplay-on-viewport !overflow-visible animate-carousel">
                    <div class="swiper-wrapper">
                        <?php $list = [
                            '../assets/image/photo/2.jpg',
                            '../assets/image/photo/15.jpg',
                            '../assets/image/photo/16.jpg',
                            '../assets/image/photo/5.jpg',
                            '../assets/image/photo/7.jpg',
                            '../assets/image/photo/10.jpg',
                        ]; ?>
                        
                        <?php foreach($list as $key => $item): ?>
                        <!-- Bu alannın loop yapısının düzgün çalışabilmesi için en az 6 veri olmalı / veri miktarıda 6dan azsa backend tarafında içerik duplicate edilebilir -->
                        <div class="swiper-slide group/slide">
                            <a href="" class="slide block aspect-[33/19] md:aspect-[4/3] sm:aspect-[4/3] rounded-[20px] relative overflow-hidden isolate group-[&.swiper-slide-prev]/slide:opacity-20 group-[&.swiper-slide-prev]/slide:scale-[0.85] group-[&.swiper-slide-next]/slide:opacity-20 group-[&.swiper-slide-next]/slide:scale-[0.85]">
                                <div class="background absolute-full overflow-hidden rounded-[20px] isolate after:duration-350 after:opacity-0 after:absolute after:bottom-0 after:left-0 after:w-full after:h-[50%] after:bg-gradient-to-t after:from-black/50 sm:after:to-black/50 sm:after:from-black/75 sm:after:h-full group-[&.swiper-slide-active]/slide:after:opacity-100"><img class="full-cover duration-450 group-hover/slide:scale-105" src="<?= $item; ?>" alt="" loading="lazy"></div>
                                <div class="content absolute z-2 left-0 bottom-0 p-[30px] w-full grid grid-cols-2 gap-[30px] items-center sm:grid-cols-1 sm:items-start sm:gap-[20px]">
                                    <div class="title text-white text-[24px] lg:text-[22px] md:text-[20px] sm:text-[18px] xs:text-[16px] font-medium leading-snug duration-450 translate-y-[30px] opacity-0 group-[&.swiper-slide-active]/slide:opacity-100 group-[&.swiper-slide-active]/slide:translate-y-0">Mercedes Fabrika Açık Halı Saha - <br>Çok Amaçlı Saha Yenileme</div>
                                    <div class="info-box sm:hidden text-white bg-white/10 border-solid border-white/24 border-[1px] backdrop-blur-xl rounded-[12px] flex gap-[45px] items-center justify-between w-fit mr-0 ml-auto px-[25px] py-[15px] duration-450 translate-y-[30px] opacity-0 group-[&.swiper-slide-active]/slide:opacity-100 group-[&.swiper-slide-active]/slide:translate-y-0 group-[&.swiper-slide-active]/slide:delay-200 group-hover/slide:bg-white/25 md:flex-col-reverse md:h-fit md:items-start sm:justify-start md:gap-[10px] sm:p-0 sm:w-full sm:!bg-transparent sm:border-0 sm:backdrop-blur-none">
                                        <div class="info"><strong>Location</strong>: City, State, Country <br>XYZ Stadium Renovation</div>
                                        <div class="date"><strong>2012</strong></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="featured-news bg-black/2 py-[90px] xl:py-[80px] lg:py-[60px] md:py-[50px] sm:py-[40px]">
            <div class="wrapper max-w-[1440px] mx-auto w-full px-[30px]">
                <div class="heading-wrapper flex items-center justify-between sm:flex-col gap-[20px] mb-[60px] xl:mb-[45px] md:mb-[30px]">
                    <!-- .text-editor içerisindeki style attribute değerleri frontendi tasarıma benzetmek adına eklenmiştir, backend aşamasında silinerek panel editöründen tanımlanmalıdır. -->
                    <div class="text-editor !max-w-none srl3">
                        <h3><strong>News & Blog</strong></h3>
                    </div>
                    <div class="navigation-wrapper flex items-center gap-[20px] srr2 sm:hidden">
                        <a href="" class="button group/button h-[52px] w-fit rounded-full bg-black flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-sun-500 srl">
                            <div class="text relative z-2 duration-350 whitespace-nowrap text-white font-medium text-[18px] lg:text-[16px]">All News</div>
                        </a>
                    </div>
                </div>
                <div class="content-wrapper grid grid-cols-2 lg:grid-cols-1 items-start gap-[25px]">
                    <a href="page-news-detail.php" class="news srl5 group duration-350 relative block overflow-hidden isolate rounded-[16px] before-full before:border-solid before:border-[1px] before:border-black/10 before:rounded-[16px] hover:before:border-sun-500 hover:shadow-[0_15px_75px_-15px_rgba(252,186,3,0.15)] hover:translate-y-[-5px] self-stretch lg:grid lg:grid-cols-[minmax(0,14fr)_minmax(0,31fr)] sm:grid-cols-1 sm:gap-0 lg:gap-[25px] lg:items-center">
                        <div class="image aspect-[36/19] sm:aspect-[16/10] sm:h-auto sm:rounded-bl-none sm:rounded-br-none lg:aspect-unset lg:h-full overflow-hidden isolate rounded-tl-[16px] rounded-tr-[16px] lg:rounded-[16px]"><img class="full-cover duration-600 group-hover:scale-105" src="../assets/image/photo/17.jpg" alt="" loading="lazy"></div>
                        <div class="context p-[30px] lg:pr-[25px] lg:pl-0 lg:py-[30px] sm:p-[30px] xs:p-[25px]">
                            <div class="date flex items-center gap-[15px] text-black/25 mb-[15px] xs:mb-[5px]">
                                <div class="icon icon-calendar text-[16px] h-[16px] xs:text-[14px] xs:h-[14px] block leading-none duration-350"></div>
                                <div class="text xs:text-[14px]">22.06.2023</div>
                            </div>
                            <div class="heading flex items-center gap-[30px] justify-between">
                                <div class="title text-[20px] sm:text-[18px] xs:text-[16px] font-bold text-mine-shaft-900 leading-snug line-clamp-2 xs:line-clamp-none">Integral Expands Production Capacity to Meet Growing Demand for Grandstands</div>
                                <button class="button lg:hidden group/button h-[52px] w-fit rounded-full bg-black flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-sun-500">
                                    <div class="text relative z-2 duration-350 whitespace-nowrap text-white font-medium text-[18px] lg:text-[16px]">Detail</div>
                                </button>
                            </div>
                        </div>
                    </a>
                    <div class="other-news grid gap-[25px] sm:hidden">
                        <?php for( $i = 18; $i <= 20 ; $i++ ): ?>
                        <a href="page-news-detail.php" class="news srr5 group duration-350 relative overflow-hidden isolate grid grid-cols-[minmax(0,14fr)_minmax(0,31fr)] sm:grid-cols-1 sm:gap-0 gap-[25px] rounded-[16px] before-full before:border-solid before:border-[1px] before:border-black/10 before:rounded-[16px] hover:before:border-sun-500 hover:shadow-[0_15px_75px_-15px_rgba(252,186,3,0.15)] hover:translate-y-[-5px] items-center">
                            <div class="image h-full w-full overflow-hidden isolate rounded-[16px] sm:aspect-[16/10] sm:h-auto sm:rounded-bl-none sm:rounded-br-none"><img class="full-cover duration-600 group-hover:scale-105" src="../assets/image/photo/<?= $i; ?>.jpg" alt="" loading="lazy"></div>
                            <div class="context pr-[25px] sm:px-[30px] py-[30px] xs:p-[25px]">
                                <div class="date flex items-center gap-[15px] text-black/25 mb-[15px] xs:mb-[5px]">
                                    <div class="icon icon-calendar text-[16px] h-[16px] xs:text-[14px] xs:h-[14px] block leading-none duration-350"></div>
                                    <div class="text xs:text-[14px]">22.06.2023</div>
                                </div>
                                <div class="title text-[20px] sm:text-[18px] xs:text-[16px] font-bold text-mine-shaft-900 leading-snug line-clamp-2 xs:line-clamp-none">Integral Expands Production Capacity to Meet Growing Demand for Grandstands</div>
                            </div>
                        </a>

                        <!-- <a href="" class="news srr5 group duration-350 relative overflow-hidden isolate grid grid-cols-[minmax(0,14fr)_minmax(0,31fr)] gap-[25px] rounded-[16px] before-full before:border-solid before:border-[1px] before:border-black/10 before:rounded-[16px] hover:before:border-sun-500 hover:shadow-[0_15px_75px_-15px_rgba(252,186,3,0.15)] hover:translate-y-[-5px] items-center xs:gap-[20px] xs:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
                            <div class="image h-full w-full overflow-hidden isolate rounded-[16px]"><img class="full-cover duration-600 group-hover:scale-105" src="../assets/image/photo/<?= $i; ?>.jpg" alt="" loading="lazy"></div>
                            <div class="context pr-[25px] xs:pr-[20px] py-[30px] xs:py-[20px]">
                                <div class="date flex items-center gap-[15px] text-black/25 mb-[15px] xs:mb-[5px]">
                                    <div class="icon icon-calendar text-[16px] h-[16px] xs:text-[14px] xs:h-[14px] block leading-none duration-350"></div>
                                    <div class="text xs:text-[14px]">22.06.2023</div>
                                </div>
                                <div class="title text-[20px] sm:text-[18px] xs:text-[16px] font-bold text-mine-shaft-900 leading-snug line-clamp-2 xs:line-clamp-none">Integral Expands Production Capacity to Meet Growing Demand for Grandstands</div>
                            </div>
                        </a> -->
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="navigation-wrapper items-center gap-[20px] srr2 hidden sm:flex justify-center mt-[30px]">
                    <a href="" class="button group/button h-[52px] w-fit rounded-full bg-black flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-sun-500 srl">
                        <div class="text relative z-2 duration-350 whitespace-nowrap text-white font-medium text-[18px] lg:text-[16px]">All News</div>
                    </a>
                </div>
            </div>
        </section>

    </main>
@endsection

@section('scripts')

@endsection