<?php
    $footerInfo = App\Models\FooterInfo::where('lang', app()->getLocale())->first();
?>
<?php $code = \App\Models\Code::where('lang', app()->getLocale())->first(); ?>
    <footer class="footer-field overflow-hidden isolate z-10 block relative<?= !empty($mc) ? ' '.$mc : ''; ?>">
        <img class="shape pointer-events-none z-2 w-[40%] max-w-[777px] h-auto block absolute left-0 bottom-0" src="../assets/image/static/shape-7.png" alt="" loading="lazy">
        <img class="shape pointer-events-none z-2 w-[33%] max-w-[624px] h-auto block absolute right-0 top-0" src="../assets/image/static/shape-8.png" alt="" loading="lazy">
        <img class="shape pointer-events-none z-2 w-[33%] max-w-[581px] h-auto block absolute right-0 bottom-0" src="../assets/image/static/shape-9.png" alt="" loading="lazy">
        <img class="shape pointer-events-none z-2 w-[25%] max-w-[423px] h-auto block absolute right-0 top-0" src="../assets/image/static/shape-10.png" alt="" loading="lazy">
        <img class="shape pointer-events-none z-2 w-[25%] max-w-[470px] h-auto block absolute right-0 top-0" src="../assets/image/static/shape-11.png" alt="" loading="lazy">
        <img class="shape pointer-events-none z-2 w-[25%] max-w-[267px] h-auto block absolute left-0 top-0" src="../assets/image/static/shape-12.png" alt="" loading="lazy">
        <div class="side-background md:!hidden bg-mine-shaft-900/33 absolute left-0 top-0 h-full pointer-events-none z-2"></div>
        <div class="background bg-cod-gray-950 absolute bottom-0 left-0 w-full h-full after-full after:bg-gradient-to-t after:from-lightning-yellow-400/1"></div>
        <div class="scroll-top md:!hidden absolute cursor-pointer z-4 top-[50%] translate-y-[-50%] translate-x-[-50%] border-solid border-[1px] border-white/20 bg-black/1 flex-center w-[70px] aspect-square rounded-full hover:border-sun-500 duration-350 backdrop-blur-xl">
            <div class="icon icon-arrow-top text-[16px] h-[16px] block leading-none duration-350 text-white"></div>
        </div>
        <div class="wrapper max-w-[1440px] relative z-3 mx-auto w-full px-[30px]">
            <div class="content-wrapper grid grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:grid-cols-1">
                <div class="brand-wrapper py-[60px] md:py-[45px] sm:py-[30px] pr-[90px] md:pr-0">
                    <a href="" class="block max-w-[215px] sm:max-w-[175px] sm:mx-auto w-full mb-[45px]"><img class="full-contain !h-auto" src="../assets/image/trademark/logo.png" alt="" loading="lazy"></a>
                    <div class="contact-info grid gap-[20px] mb-[45px]">
                        <a href="" class="text-mid-gray-500 flex gap-[15px] duration-350 hover:text-sun-500">
                            <div class="icon icon-phone text-[16px] h-[16px] block leading-relaxed"></div>
                            <div class="text font-medium text-[18px]">+90 212 678 13 13</div>
                        </a>

                        <a href="" class="text-mid-gray-500 flex gap-[15px] duration-350 hover:text-sun-500">
                            <div class="icon icon-envelope text-[16px] h-[16px] block leading-relaxed"></div>
                            <div class="text font-medium text-[18px]">info@stilastructure.com.tr</div>
                        </a>

                        <a href="" class="text-mid-gray-500 flex gap-[15px] duration-350 hover:text-sun-500">
                            <div class="icon icon-pin text-[16px] h-[16px] block leading-relaxed"></div>
                            <div class="text font-medium text-[18px]">Metro 34 Plaza No: 23/99, IOSB Bedrettin Dalan Bulvarı Basaksehir, Istanbul / Türkiye</div>
                        </a>
                    </div>
                    <div class="social flex items-center gap-[30px] mb-[20px] sm:mb-0">
                        <?php $list = [ 'twitter', 'facebook', 'youtube', 'linkedin', 'instagram' ]; ?>
                        <?php foreach($list as $key => $item): ?>
                        <a href="" class="block duration-350 text-mid-gray-500 hover:text-sun-500"><div class="icon icon-<?= $item; ?> text-[24px] h-[24px] block leading-none"></div></a>
                        <?php endforeach; ?>
                    </div>
                    <div class="links flex items-center flex-wrap gap-y-[15px] gap-x-[30px] sm:hidden">
                        <a href="" class="block text-mid-gray-500 hover:text-sun-500 duration-350">Blog</a>
                        <div class="split h-[10px] w-[1px] shrink-0 bg-mid-gray-500"></div>
                        <a href="" class="block text-mid-gray-500 hover:text-sun-500 duration-350">Company News</a>
                    </div>
                </div>
                <div class="menu-general-wrapper sm:hidden py-[60px] sm:py-[45px] pl-[90px] md:pl-0 flex justify-between md:border-0 md:border-t-[1px] md:border-solid md:border-white/6 sm:flex-col">
                    <div class="menu-wrapper">
                        <div class="title text-white text-[20px] mb-[20px] ml-[5px]">Menu</div>
                        <nav class="links grid gap-[10px]">
                            <?php $list = [ 'Home', 'About Us', 'Who We Are ', 'What We Are Doing ', 'Certificates', 'Referances', 'Contact' ]; ?>
                            <?php foreach($list as $key => $item): ?>
                            <a href="" class="link w-fit group flex text-[18px] items-center gap-[5px]"><div class="line w-0 h-[1px] bg-sun-500 group-hover:w-[5px] duration-350"></div><div class="text text-mid-gray-500 group-hover:text-sun-500 duration-350"><?= $item; ?></div></a>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                    <div class="split self-stretch shrink-0 w-[1px] bg-white/6 sm:w-full sm:h-[1px] sm:my-[30px]"></div>
                    <div class="menu-wrapper">
                        <div class="title text-white text-[20px] mb-[20px] ml-[5px]">Product Categories</div>
                        <nav class="links grid gap-[10px]">
                            <?php $list = [ 'Grandstands', 'Stadiums', 'Roofs', 'Stages - Platforms', 'Telescobic', 'Mobile Tribun', 'Seating', 'Living Spaces', 'Lighting' ]; ?>
                            <?php foreach($list as $key => $item): ?>
                            <a href="" class="link w-fit group flex text-[18px] items-center gap-[5px]"><div class="line w-0 h-[1px] bg-sun-500 group-hover:w-[5px] duration-350"></div><div class="text text-mid-gray-500 group-hover:text-sun-500 duration-350"><?= $item; ?></div></a>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                    <div class="split self-stretch shrink-0 w-[1px] bg-white/6 sm:w-full sm:h-[1px] sm:my-[30px]"></div>
                    <div class="menu-wrapper">
                        <div class="title text-white text-[20px] mb-[20px] ml-[5px]">Services</div>
                        <nav class="links grid gap-[10px]">
                            <?php $list = [ 'Design & Project', 'Renovation', 'Installation', 'Maintanance' ]; ?>
                            <?php foreach($list as $key => $item): ?>
                            <a href="" class="link w-fit group flex text-[18px] items-center gap-[5px]"><div class="line w-0 h-[1px] bg-sun-500 group-hover:w-[5px] duration-350"></div><div class="text text-mid-gray-500 group-hover:text-sun-500 duration-350"><?= $item; ?></div></a>
                            <?php endforeach; ?>
                        </nav>

                        <div class="language group/lang relative flex items-center mt-[90px] sm:mt-[30px] sm:w-fit">
                            <div class="current cursor-pointer h-[48px] rounded-full border-solid border-[1.5px] border-white/20 flex items-center justify-center gap-[7.5px] px-[15px] duration-350 group-hover/lang:border-white text-white/80 group-hover/lang:text-white">
                                <img class="w-[24px] aspect-square block object-cover object-center" src="../assets/image/static/en.png" alt="" loading="lazy">
                                <div class="text whitespace-nowrap">EN</div>
                                <div class="icon icon-chevron-bottom-2 text-[10px] h-[8px] block leading-none duration-350 transition-transform group-hover/lang:translate-y-0 translate-y-[2px] rotate-180 group-hover/lang:rotate-0 sm:hidden"></div>
                            </div>
                            <ul class="options bg-black/50 p-[20px] sm:p-[15px] grid grid-cols-2 gap-[10px] sm:gap-[5px] absolute bottom-full left-[50%] translate-x-[-50%] w-max rounded-[20px] backdrop-blur-xl after-full after:pointer-events-none after:border-[1px] after:border-white after:border-solid after:bg-transparent after:rounded-[20px] after:[mask-image:linear-gradient(0deg,transparent,black)] after:opacity-40 duration-350 opacity-0 pointer-events-none invisible translate-y-[-15px] group-hover/lang:opacity-100 group-hover/lang:pointer-events-auto group-hover/lang:visible group-hover/lang:translate-y-0 group-hover/lang:delay-250 sm:left-0 sm:translate-x-0">
                                <?php $list = [
                                    ['title' => 'TR', 'image' => '../assets/image/static/tr.png', 'url' => 'tr'],
                                    ['title' => 'EN', 'image' => '../assets/image/static/en.png', 'url' => 'en'],
                                    ['title' => 'AR', 'image' => '../assets/image/static/ar.png', 'url' => 'ar'],
                                    ['title' => 'RU', 'image' => '../assets/image/static/ru.png', 'url' => 'ru'],
                                    ['title' => 'ES', 'image' => '../assets/image/static/es.png', 'url' => 'es'],
                                    ['title' => 'FR', 'image' => '../assets/image/static/fr.png', 'url' => 'fr'],
                                ]; ?>
                                <?php $url = explode('/', $_SERVER['SCRIPT_NAME']); $url = end($url); ?>
                                <?php foreach($list as $key => $item): ?>
                                <li class="option group/option<?= $item['url'] == $url ? ' is-active' : ''; ?>">
                                    <a href="" class="flex items-center gap-[10px] rounded-[12px] bg-black/10 px-[12.5px] py-[10px] sm:px-[10px] sm:py-[7.5px] relative before-full before:rounded-[12px] before:border-solid before:border-[1px] before:border-white/14 group-hover/option:before:border-sun-500 group-[&.is-active]/option:before:border-sun-500">
                                        <div class="image w-[20px] aspect-square shrink-0"><img class="full-cover" src="<?= $item['image']; ?>" alt="" loading="lazy"></div>
                                        <div class="text text-white/70 duration-350 group-hover/option:text-white group-[&.is-active]/option:text-white sm:text-[14px]"><?= $item['title']; ?></div>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright-wrapper grid grid-cols-[minmax(0,1fr)_minmax(0,2fr)] md:grid-cols-1 md:gap-[15px] items-center py-[30px] md:border-0 md:border-t-[1px] md:border-solid md:border-white/6 sm:pt-0 sm:border-t-0">
                <div class="brand-name text-nobel-400/85 text-[18px] sm:text-[16px] pr-[90px] md:pr-0 md:text-center sm:text-left">Stila Structure is a Brand of <a href="" class="text-sun-500 duration-350 hover:text-saffron-400">Integral Group</a></div>
                <div class="copyright-content sm:hidden flex md:flex-col items-center gap-[20px] justify-between pl-[90px] md:pl-0 relative before:absolute before:top-[-30px] before:right-0 before:w-[calc(100%-90px)] before:h-[1px] before:bg-white/6 md:before:hidden">
                    <div class="text text-[18px] sm:text-[16px] text-nobel-400/85 sm:text-center">© 2023 <a href="" class="font-bold text-sun-500 hover:text-saffron-400 duration-350">stilastructure.com</a> | All Rights Reserved</div>
                    <a href="" class="block max-w-[120px]"><img class="full-contain !h-auto" src="../assets/image/trademark/brand.png" alt="" loading="lazy"></a>
                </div>
            </div>
        </div>
    </footer>

</penta-yazilim>

        <section id="popup-gdpr" class="hidden !bg-white !rounded-none !m-0 !p-[60px] md:!p-[30px] !max-w-[768px] w-full">
            <div class="inner w-full">
                <div class="text-editor mx-auto relative !max-w-none">
                    <h4>KİŞİSEL VERİLERİN KORUNMASI</h4>
                    <h5>İNTERNET SİTESİ ÇEREZ POLİTİKASI</h5>

                    <p>Kişisel verileriniz; veri sorumlusu olarak Firma Adı (“ŞİRKET” veya Firma Adı” olarak adlandırılacaktır.) tarafından işletilen (www.alanadi.com) internet sitesini ziyaret edenlerin gizliliğini korumak Kurumumuzun önde gelen ilkelerindendir. Bu Çerez Kullanımı Politikası (“Politika”), tüm web sitesi ziyaretçilerimize ve kullanıcılarımıza hangi tür çerezlerin hangi koşullarda kullanıldığını açıklamaktadır.</p>
                    <p>Çerezler, bilgisayarınız ya da mobil cihazınız üzerinden ziyaret ettiğiniz internet siteleri tarafından cihazınıza veya ağ sunucusuna depolanan küçük metin dosyalarıdır.</p>
                    <p>Genellikle ziyaret ettiğiniz internet sitesini kullanmanız sırasında size kişiselleştirilmiş bir deneyim sunmak, sunulan hizmetleri geliştirmek ve deneyiminizi iyileştirmek için kullanılır ve bir internet sitesinde gezinirken kullanım kolaylığına katkıda bulunabilir. Çerez kullanılmasını tercih etmezseniz tarayıcınızın ayarlarından Çerezleri silebilir ya da engelleyebilirsiniz. Ancak bunun internet sitemizi kullanımınızı etkileyebileceğini hatırlatmak isteriz. Tarayıcınızdan Çerez ayarlarınızı değiştirmediğiniz sürece bu sitede çerez kullanımını kabul ettiğinizi varsayacağız.</p>

                    <h6>1. ÇEREZLERDE HANGİ TÜR VERİLER İŞLENİR?</h6>
                    <p>İnternet sitelerinde yer alan çerezlerde, türüne bağlı olarak, siteyi ziyaret ettiğiniz cihazdaki tarama ve kullanım tercihlerinize ilişkin veriler toplanmaktadır. Bu veriler, eriştiğiniz sayfalar, incelediğiniz hizmet ve ürünler, tercih ettiğiniz dil seçeneği ve diğer tercihlerinize dair bilgileri kapsamaktadır.</p>

                    <h6>2. ÇEREZ NEDİR ve KULLANIM AMAÇLARI NELERDİR?</h6>
                    <p>Çerezler, ziyaret ettiğiniz internet siteleri tarafından tarayıcılar aracılığıyla cihazınıza veya ağ sunucusuna depolanan küçük metin dosyalarıdır. Sitede tercih ettiğiniz dil ve diğer ayarları içeren bu küçük metin dosyaları, siteye bir sonraki ziyaretinizde tercihlerinizin hatırlanmasına ve sitedeki deneyiminizi iyileştirmek için hizmetlerimizde geliştirmeler yapmamıza yardımcı olur. Böylece bir sonraki ziyaretinizde daha iyi ve kişiselleştirilmiş bir kullanım deneyimi yaşayabilirsiniz.</p>
                    <p>İnternet Sitemizde çerez kullanılmasının başlıca amaçları aşağıda sıralanmaktadır:</p>
                    <ul>
                        <li>İnternet sitesinin işlevselliğini ve performansını arttırmak yoluyla sizlere sunulan hizmetleri geliştirmek,</li>
                        <li>İnternet Sitesini iyileştirmek ve İnternet Sitesi üzerinden yeni özellikler sunmak ve sunulan özellikleri sizlerin tercihlerine göre kişiselleştirmek;</li>
                        <li>İnternet Sitesinin, sizin ve Kurum’un hukuki ve ticari güvenliğinin teminini sağlamak, Site üzerinden sahte işlemlerin gerçekleştirilmesini önlemek;</li>
                        <li>5651 sayılı Internet Ortamında Yapılan Yayınların Düzenlenmesi ve Bu Yayınlar Yoluyla İşlenen Suçlarla Mücadele Edilmesi Hakkında Kanun ve Internet Ortamında Yapılan Yayınların Düzenlenmesine Dair Usul ve Esaslar Hakkında Yönetmelik’ten kaynaklananlar başta olmak üzere, kanuni ve sözleşmesel yükümlülüklerini yerine getirmek.</li>
                    </ul>

                    <h5>3.İNTERNET SİTEMİZDE KULLANILAN ÇEREZ TÜRLERİ</h5>

                    <h6>3.1.Oturum Çerezleri</h6>
                    <p>Oturum çerezlerini ziyaretinizi süresince internet sitesinin düzgün bir şekilde çalışmasının teminini sağlamaktadır. Sitelerimizin ve sizin, ziyaretinizde güvenliğini, sürekliliğini sağlamak gibi amaçlarla kullanılırlar. Oturum çerezleri geçici çerezlerdir, siz tarayıcınızı kapatıp sitemize tekrar geldiğinizde silinir, kalıcı değillerdir.</p>

                    <h6>3.2.Kalıcı Çerezler</h6>
                    <p>Bu tür çerezler tercihlerinizi hatırlamak için kullanılır ve tarayıcılar vasıtasıyla cihazınızda depolanır Kalıcı çerezler, sitemizi ziyaret ettiğiniz tarayıcınızı kapattıktan veya bilgisayarınızı yeniden başlattıktan sonra bile saklı kalır. Tarayıcınızın ayarlarından silinene kadar bu çerezler tarayıcınızın alt klasörlerinde tutulurlar.</p>
                    <p>Kalıcı çerezlerin bazı türleri; İnternet Sitesini kullanım amacınız gibi hususlar göz önünde bulundurarak sizlere özel öneriler sunulması için kullanılabilmektedir.</p>
                    <p>Kalıcı çerezler sayesinde İnternet Sitemizi aynı cihazla tekrardan ziyaret etmeniz durumunda, cihazınızda İnternet Sitemiz tarafından oluşturulmuş bir çerez olup olmadığı kontrol edilir ve var ise, sizin siteyi daha önce ziyaret ettiğiniz anlaşılır ve size iletilecek içerik bu doğrultuda belirlenir ve böylelikle sizlere daha iyi bir hizmet sunulur.</p>

                    <h6>3.3.Zorunlu/Teknik Çerezler</h6>
                    <p>Ziyaret ettiğiniz internet sitesinin düzgün şekilde çalışabilmesi için zorunlu çerezlerdir. Bu tür çerezlerin amacı, sitenin çalışmasını sağlamak yoluyla gerekli hizmet sunmaktır. Örneğin, internet sitesinin güvenli bölümlerine erişmeye, özelliklerini kullanabilmeye, üzerinde gezinti yapabilmeye olanak verir.</p>

                    <h6>3.4.Analitik Çerezler</h6>
                    <p>İnternet sitesinin kullanım şekli, ziyaret sıklığı ve sayısı, hakkında bilgi toplayan ve ziyaretçilerin siteye nasıl geçtiğini gösterirler. Bu tür çerezlerin kullanım amacı, sitenin işleyiş biçimini iyileştirerek performans arttırmak ve genel eğilim yönünü belirlemektir. Ziyaretçi kimliklerinin tespitini sağlayabilecek verileri içermezler. Örneğin, gösterilen hata mesajı sayısı veya en çok ziyaret edilen sayfaları gösterirler.</p>

                    <h6>3.5.İşlevsel/Fonksiyonel Çerezler</h6>
                    <p>Ziyaretçinin site içerisinde yaptığı seçimleri kaydederek bir sonraki ziyarette hatırlar. Bu tür çerezlerin amacı ziyaretçilere kullanım kolaylığı sağlamaktır. Örneğin, site kullanıcısının ziyaret ettiği her bir sayfada kullanıcı şifresini tekrar girmesini önler.</p>

                    <h6>3.6. Hedefleme/Reklam Çerezleri</h6>
                    <p>Ziyaretçilere sunulan reklamların etkinliğinin ölçülmesi ve reklamların kaç kere görüntülendiğinin hesaplanmasını sağlarlar. Bu tür çerezlerin amacı, ziyaretçilerin ilgi alanlarına özelleştirilmiş reklamların sunulmasıdır.</p>
                    <p>Aynı şekilde, ziyaretçilerin gezinmelerine özel olarak ilgi alanlarının tespit edilmesini ve uygun içeriklerin sunulmasını sağlarlar. Örneğin, ziyaretçiye gösterilen reklamın kısa süre içinde tekrar gösterilmesini engeller.</p>

                    <h5>4.ÇEREZ TERCİHLERİ NASIL YÖNETİLİR?</h5>
                    <p>Çerezlerin kullanımına ilişkin tercihlerinizi değiştirmek ya da çerezleri engellemek veya silmek için tarayıcınızın ayarlarını değiştirmeniz yeterlidir.</p>
                    <p>Birçok tarayıcı çerezleri kontrol edebilmeniz için size çerezleri kabul etme veya reddetme, yalnızca belirli türdeki çerezleri kabul etme ya da bir internet sitesinin cihazınıza çerez depolamayı talep ettiğinde tarayıcı tarafından uyarılma seçeneği sunar.</p>
                    <p>Aynı zamanda, daha önce tarayıcınıza kaydedilmiş çerezlerin silinmesi de mümkündür.</p>
                    <p>Çerezleri devre dışı bırakır veya reddederseniz, bazı tercihleri manuel olarak ayarlamanız gerekebilir, hesabınızı tanıyamayacağımız ve ilişkilendiremeyeceğimiz için internet sitesindeki bazı özellikler ve hizmetler düzgün çalışmayabilir. Tarayıcınızın ayarlarını aşağıdaki tablodan ilgili link’e tıklayarak değiştirebilirsiniz.</p>

                    <h5>5.İNTERNET SİTESİ GİZLİLİK POLİTİKASI’NIN YÜRÜRLÜĞÜ</h5>
                    <p>İnternet Sitesi Gizlilik Politikası …………………………………..tarihlidir. Politika’nın tümünün veya belirli maddelerinin yenilenmesi durumunda Politika’nın yürürlük tarihi güncellenecektir. Gizlilik Politikası Kurum’un internet sitesinde (www.alanadi.com) yayımlanır ve kişisel veri sahiplerinin talebi üzerine ilgili kişilerin erişimine sunulur.</p>
                    <p>Firma Adı<br>Adres: Mahalle Adı Sokak Adı. No: 1/A, 34444 İlçe Adı/İl Adı<br>Telefon: +90 216 555 55 55<br>E – Posta: mail@alanadi.com<br>Web Adresi: www.alanadi.com</p>
                </div>
            </div>
        </section>

        <div class="body-overlay cursor-pointer pointer-events-none fixed-full z-70 bg-black/50 opacity-0 duration-350 [&.is-active]:pointer-events-auto [&.is-active]:opacity-100"></div>

        <!-- close-cookie => bu classa sahip olanlara tıklayınca cookie kapanıyor -->
        <!-- accept-cookie => bu classa sahip olanlara tıklayınca cookie kabul edilip öyle kapanıyor -->
        <div class="cookie-box duration-450 max-h-screen overflow-y-auto scrollbar scrollbar-w-[5px] scrollbar-track-secondary scrollbar-thumb-primary scrollbar-thumb-rounded-full fixed bottom-[30px] sm:left-0 sm:bottom-0 left-[30px] z-[120] p-[30px] bg-black max-w-[625px] translate-y-[125%] ease-manidar">
            <div class="close close-cookie absolute right-[20px] top-[20px] cursor-pointer group/close"><div class="icon group-hover/close:text-primary group-hover/close:rotate-90 icon-cross text-white text-[14px] h-[14px] block leading-none duration-350"></div></div>
            <div class="text-field text-white">
                <div class="title font-medium text-[18px] mb-[15px]">Çerez Ayarları</div>
                <div class="expo text-[14px] sm:text-[12px] text-white/50">Bu web sitesinde, cihaz bilgilerini ve kişisel verileri işlemek için çerezleri ve benzer işlevleri kullanıyoruz. İşleme, içeriğin, harici hizmetlerin ve üçüncü şahısların unsurlarının, istatistiksel analiz/ölçümün, kişiselleştirilmiş reklamcılığın ve sosyal medyanın entegrasyonunun entegrasyonuna hizmet eder. İşleve bağlı olarak, veriler üçüncü taraflara aktarılır ve onlar tarafından işlenir. Bu onay isteğe bağlıdır, web sitemizin kullanımı için gerekli değildir ve sol alttaki simge kullanılarak herhangi bir zamanda iptal edilebilir.</div>
            </div>
            <div class="split my-[20px] bg-white/5 w-full h-[1px]"></div>
            <div class="options-field flex items-center justify-between sm:flex-col sm:gap-[15px] sm:items-start">
                <div class="custom-check flex items-center gap-[10px]">
                    <div class="title text-[14px] text-white/75">Fonksiyonel</div>
                    <div class="selected-option h-[30px] rounded-full flex-center px-[20px] shadow-[inset_0_0_0_1px_rgba(255,255,255,0.1)]">
                        <div class="text text-[12px] font-medium text-[#019B07]">Her Zaman Aktif</div>
                    </div>
                </div>
                <div class="custom-check flex items-center gap-[10px]">
                    <div class="title text-[14px] text-white/75">İstatistik</div>
                    <div class="check-option relative">
                        <input type="checkbox" class="absolute-full opacity-0 relative-2 cursor-pointer peer">
                        <div class="box h-[20px] pointer-events-none w-[42px] duration-350 rounded-full bg-white/15 after:absolute after:left-[4px] after:top-[4px] after:w-[12px] after:h-[12px] after:rounded-full after:bg-white after:duration-350 peer-checked:bg-white/25 peer-checked:after:translate-x-[22px]"></div>
                    </div>
                </div>
                <div class="custom-check flex items-center gap-[10px]">
                    <div class="title text-[14px] text-white/75">Pazarlama</div>
                    <div class="check-option relative">
                        <input type="checkbox" class="absolute-full opacity-0 relative-2 cursor-pointer peer">
                        <div class="box h-[20px] pointer-events-none w-[42px] duration-350 rounded-full bg-white/15 after:absolute after:left-[4px] after:top-[4px] after:w-[12px] after:h-[12px] after:rounded-full after:bg-white after:duration-350 peer-checked:bg-white/25 peer-checked:after:translate-x-[22px]"></div>
                    </div>
                </div>
            </div>
            <div class="split my-[20px] bg-white/5 w-full h-[1px]"></div>
            <div class="action-field grid grid-cols-3 sm:grid-cols-1 gap-[15px] sm:flex-col">
                <button class="accept-cookie button group/button h-[48px] w-full rounded-full bg-primary flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:bg-white">
                    <div class="text relative z-2 duration-350 whitespace-nowrap text-black font-medium text-[14px]">Çerezleri Kabul Et</div>
                </button>
                <button class="button group/button h-[48px] w-full rounded-full border-solid border-[1.5px] border-primary/50 flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:border-primary">
                    <div class="text relative z-2 duration-350 whitespace-nowrap text-white text-[14px]">Reddetmek</div>
                </button>
                <button class="button group/button h-[48px] w-full rounded-full border-solid border-[1.5px] border-white/20 flex items-center justify-center gap-[15px] px-[25px] duration-350 hover:border-white">
                    <div class="text relative z-2 duration-350 whitespace-nowrap text-white text-[14px]">Ayarları Kaydet</div>
                </button>
            </div>
            <div class="link-field mt-[30px]">
                <a href="" class="text-white/50 duration-350 hover:text-white underline text-[13px] font-medium">Kişisel Verilerin Korunması</a>
                <span class="mx-[10px] text-black/50">|</span>
                <a href="" class="text-white/50 duration-350 hover:text-white underline text-[13px] font-medium">Gizlilik</a>
            </div>
        </div>
        
        <!-- Önbellek tutmasın diye ekledim '?id<?= rand(); ?>' yazısını silersin -->
        <script src="../assets/js/script.js?id<?= rand(); ?>"></script>
        <script src="../assets/js/utils.js?id<?= rand(); ?>"></script>
    </body>
</html>