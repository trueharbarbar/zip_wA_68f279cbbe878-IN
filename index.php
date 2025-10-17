<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : '4wzvvlyjhjw4yyp584jftfngcfw4psvf';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
?>
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mutchoria: मैच-3 गेम डेवलपमेंट में अग्रणी एजेंसी। अद्वितीय गेमप्ले, शानदार ग्राफिक्स, बेजोड़ अनुभव। ग्राहकों और निवेशकों को आकर्षित करें।">
    <meta name="keywords" content="Mutchoria, मैच-3 गेम, गेम डेवलपमेंट, गेमिंग एजेंसी, मोबाइल गेम, गेम डिजाइन, गेम स्टूडियो, भारत, निवेश, गेमिंग">
    <title>Mutchoria - मैच-3 गेम डेवलपमेंट एजेंसी</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="site-files/global.css">
<link rel="icon" type="image/png" href="site-files/img/favicon.png">
</head>
<body>
    <header class="main-header fixed-top bg-transparent" id="navbar">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="./">
                    <img src="site-files/img/logo.png" alt="Mutchoria Logo" class="logo img-fluid me-2">
                    <span class="site-name">Mutchoria</span>
                </a>
                <button class="navbar-toggler burger-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto nav-links">
                        <li class="nav-item">
                            <a class="nav-link" href="#services">सेवाएं</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#portfolio">पोर्टफोलियो</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">हमारे बारे में</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">संपर्क करें</a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-primary btn-cta" href="#contact">गेम ऑर्डर करें</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="main-hero vh-100 d-flex align-items-center text-center text-white position-relative" style="background-image: url('site-files/img/media/match3-hero-bg_2.jpg');" data-aos="fade-in" data-aos-duration="1500">
            <div class="overlay"></div>
            <div class="container position-relative z-index-1">
                <h1 class="display-3 fw-bold mb-4 hero-title" data-aos="fade-up" data-aos-delay="300">Mutchoria: आपके मैच-3 गेम सपनों को हकीकत में बदलना</h1>
                <p class="lead mb-5 hero-subtitle" data-aos="fade-up" data-aos-delay="500">अद्वितीय गेमप्ले, शानदार ग्राफिक्स, बेजोड़ अनुभव।</p>
                <a href="#contact" class="btn btn-primary btn-lg hero-cta" data-aos="fade-up" data-aos-delay="700">प्रोजेक्ट शुरू करें</a>
            </div>
        </section>

        <section id="about" class="about-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">हमारे बारे में</h2>
                <div class="timeline-container">
                    <div class="timeline-item" data-aos="fade-right" data-aos-delay="100">
                        <div class="timeline-date">2018</div>
                        <div class="timeline-icon"><i class="fa-solid fa-gamepad"></i></div>
                        <div class="timeline-content">
                            <h3>स्थापना और मिशन</h3>
                            <p>Mutchoria की स्थापना मैच-3 गेमिंग के लिए एक नया मानक स्थापित करने के उद्देश्य से की गई थी। हमारा मिशन आकर्षक और उच्च गुणवत्ता वाले गेम बनाना है जो खिलाड़ियों को मोहित करें।</p>
                        </div>
                    </div>
                    <div class="timeline-item" data-aos="fade-left" data-aos-delay="200">
                        <div class="timeline-date">2020</div>
                        <div class="timeline-icon"><i class="fa-solid fa-star"></i></div>
                        <div class="timeline-content">
                            <h3>पहला बड़ा प्रोजेक्ट</h3>
                            <p>हमने अपना पहला बड़ा मैच-3 प्रोजेक्ट सफलतापूर्वक लॉन्च किया, जिसने लाखों खिलाड़ियों का ध्यान आकर्षित किया और हमें उद्योग में पहचान दिलाई।</p>
                        </div>
                    </div>
                    <div class="timeline-item" data-aos="fade-right" data-aos-delay="300">
                        <div class="timeline-date">2022</div>
                        <div class="timeline-icon"><i class="fa-solid fa-users"></i></div>
                        <div class="timeline-content">
                            <h3>टीम विस्तार और विशेषज्ञता</h3>
                            <p>हमने अपनी प्रतिभाशाली टीम का विस्तार किया, जिसमें अनुभवी डिजाइनर, डेवलपर और कलाकार शामिल थे, जिससे हमारी विशेषज्ञता और क्षमताओं में वृद्धि हुई।</p>
                        </div>
                    </div>
                    <div class="timeline-item" data-aos="fade-left" data-aos-delay="400">
                        <div class="timeline-date">2024</div>
                        <div class="timeline-icon"><i class="fa-solid fa-trophy"></i></div>
                        <div class="timeline-content">
                            <h3>नवाचार पुरस्कार</h3>
                            <p>हमारे रचनात्मक और तकनीकी नवाचारों के लिए हमें प्रतिष्ठित 'गेमिंग इनोवेशन अवार्ड' से सम्मानित किया गया, जो हमारी उत्कृष्टता की प्रतिबद्धता को दर्शाता है।</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="services-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">हमारी सेवाएं</h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-card h-100 text-center p-4">
                            <div class="service-icon mb-3"><i class="fa-solid fa-puzzle-piece"></i></div>
                            <h3 class="service-title">मैच-3 गेम डेवलपमेंट</h3>
                            <p class="service-description">शुरुआत से अंत तक आकर्षक मैच-3 गेम का पूर्ण विकास। हम आपके विचारों को एक सफल गेम में बदलते हैं।</p>
                        </div>
                    </div>
                    <div class="col" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-card h-100 text-center p-4">
                            <div class="service-icon mb-3"><i class="fa-solid fa-palette"></i></div>
                            <h3 class="service-title">लेवल और कैरेक्टर डिजाइन</h3>
                            <p class="service-description">अद्वितीय और यादगार स्तरों और पात्रों का निर्माण जो आपके गेम को जीवंत बनाते हैं और खिलाड़ियों को जोड़े रखते हैं।</p>
                        </div>
                    </div>
                    <div class="col" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-card h-100 text-center p-4">
                            <div class="service-icon mb-3"><i class="fa-solid fa-bug"></i></div>
                            <h3 class="service-title">ऑप्टिमाइजेशन और टेस्टिंग</h3>
                            <p class="service-description">यह सुनिश्चित करने के लिए गहन अनुकूलन और परीक्षण कि आपका गेम सुचारू रूप से चले और उच्चतम गुणवत्ता प्रदान करे।</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="advantages" class="advantages-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">हमारे फायदे</h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col" data-aos="fade-up" data-aos-delay="100">
                        <div class="advantage-card h-100 text-center p-4">
                            <div class="advantage-icon mb-3"><i class="fa-solid fa-bolt"></i></div>
                            <h3 class="advantage-title">तेज डेवलपमेंट</h3>
                            <p class="advantage-description">कुशल कार्यप्रवाह और अनुभवी टीम के साथ, हम आपके गेम को रिकॉर्ड समय में विकसित करते हैं।</p>
                        </div>
                    </div>
                    <div class="col" data-aos="fade-up" data-aos-delay="200">
                        <div class="advantage-card h-100 text-center p-4">
                            <div class="advantage-icon mb-3"><i class="fa-solid fa-lightbulb"></i></div>
                            <h3 class="advantage-title">रचनात्मक समाधान</h3>
                            <p class="advantage-description">हम आपके गेम को भीड़ से अलग दिखाने के लिए नवीन और रचनात्मक विचार प्रदान करते हैं।</p>
                        </div>
                    </div>
                    <div class="col" data-aos="fade-up" data-aos-delay="300">
                        <div class="advantage-card h-100 text-center p-4">
                            <div class="advantage-icon mb-3"><i class="fa-solid fa-briefcase"></i></div>
                            <h3 class="advantage-title">बड़े प्रोजेक्ट्स का अनुभव</h3>
                            <p class="advantage-description">हमने सफलतापूर्वक कई बड़े और जटिल गेमिंग प्रोजेक्ट्स को संभाला है, जिससे आपको आत्मविश्वास मिलता है।</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="portfolio" class="portfolio-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">हमारा पोर्टफोलियो</h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col" data-aos="zoom-in" data-aos-delay="100">
                        <div class="portfolio-card h-100">
                            <img src="site-files/img/media/gem-quest-saga_2.png" class="img-fluid portfolio-img" alt="गेम प्रोजेक्ट 1">
                            <div class="portfolio-content p-3">
                                <h3>जेम क्वेस्ट सागा</h3>
                                <p>एक जादुई दुनिया में रत्नों का मिलान करने वाला एक रोमांचक साहसिक खेल।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="200">
                        <div class="portfolio-card h-100">
                            <img src="site-files/img/media/candy-crunch-mania.png" class="img-fluid portfolio-img" alt="गेम प्रोजेक्ट 2">
                            <div class="portfolio-content p-3">
                                <h3>कैंडी क्रंच मेनिया</h3>
                                <p>रंगीन कैंडीज और मीठी चुनौतियों से भरा एक व्यसनी मैच-3 पहेली खेल।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="300">
                        <div class="portfolio-card h-100">
                            <img src="site-files/img/media/enchanted-forest.png" class="img-fluid portfolio-img" alt="गेम प्रोजेक्ट 3">
                            <div class="portfolio-content p-3">
                                <h3>एन्chanted फॉरेस्ट</h3>
                                <p>एक रहस्यमय जंगल में छिपे खजानों को खोजने के लिए एक काल्पनिक यात्रा।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="400">
                        <div class="portfolio-card h-100">
                            <img src="site-files/img/media/space-gems.png" class="img-fluid portfolio-img" alt="गेम प्रोजेक्ट 4">
                            <div class="portfolio-content p-3">
                                <h3>स्पेस जेम्स</h3>
                                <p>अंतरिक्ष में स्थापित एक भविष्यवादी मैच-3 गेम जिसमें एलियन रत्नों का मिलान करना है।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="500">
                        <div class="portfolio-card h-100">
                            <img src="site-files/img/media/secret-garden.png" class="img-fluid portfolio-img" alt="गेम प्रोजेक्ट 5">
                            <div class="portfolio-content p-3">
                                <h3>सीक्रेट गार्डन</h3>
                                <p>एक शांत बगीचे में पौधों और फूलों का मिलान करने वाला एक आरामदायक पहेली खेल।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="600">
                        <div class="portfolio-card h-100">
                            <img src="site-files/img/media/pirate-treasure.png" class="img-fluid portfolio-img" alt="गेम प्रोजेक्ट 6">
                            <div class="portfolio-content p-3">
                                <h3>पाइरेट ट्रेजर</h3>
                                <p>समुद्री डाकुओं के साथ खजाने की खोज और मैच-3 पहेलियों से भरा एक रोमांचक खेल।</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="team" class="team-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">हमारी टीम से मिलें</h2>
                <div class="row justify-content-center mb-5 founder-spotlight">
                    <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                        <div class="d-flex flex-column flex-md-row align-items-center founder-card p-4 h-100">
                            <img src="site-files/img/amit-sharma.jpg" alt="अमित शर्मा" class="img-fluid rounded-circle founder-img me-md-4 mb-3 mb-md-0">
                            <div class="founder-bio text-center text-md-start">
                                <h3 class="founder-name">अमित शर्मा</h3>
                                <p class="founder-role">सह-संस्थापक और सीईओ</p>
                                <p>अमित के पास गेम डेवलपमेंट उद्योग में 15 से अधिक वर्षों का अनुभव है। उनका दृष्टिकोण Mutchoria को मैच-3 गेमिंग में सबसे आगे ले जाता है।</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="d-flex flex-column flex-md-row align-items-center founder-card p-4 h-100">
                            <img src="site-files/img/priya-singh.jpg" alt="प्रिया सिंह" class="img-fluid rounded-circle founder-img me-md-4 mb-3 mb-md-0">
                            <div class="founder-bio text-center text-md-start">
                                <h3 class="founder-name">प्रिया सिंह</h3>
                                <p class="founder-role">सह-संस्थापक और क्रिएटिव डायरेक्टर</p>
                                <p>प्रिया रचनात्मकता और डिजाइन के लिए एक जुनून लाती हैं, यह सुनिश्चित करती हैं कि प्रत्येक गेम एक दृश्य और गेमप्ले उत्कृष्ट कृति हो।</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-cols-1 row-cols-md-4 g-4 team-grid">
                    <div class="col" data-aos="zoom-in" data-aos-delay="300">
                        <div class="team-member-card h-100 text-center p-3">
                            <img src="site-files/img/rahul-verma.jpg" alt="राहुल वर्मा" class="img-fluid rounded-circle member-img mb-3">
                            <h4 class="member-name">राहुल वर्मा</h4>
                            <p class="member-role">लीड डेवलपर</p>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="400">
                        <div class="team-member-card h-100 text-center p-3">
                            <img src="site-files/img/neha-patel.jpg" alt="नेहा पटेल" class="img-fluid rounded-circle member-img mb-3">
                            <h4 class="member-name">नेहा पटेल</h4>
                            <p class="member-role">सीनियर गेम डिजाइनर</p>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="500">
                        <div class="team-member-card h-100 text-center p-3">
                            <img src="site-files/img/ajay-rao.jpg" alt="अजय राव" class="img-fluid rounded-circle member-img mb-3">
                            <h4 class="member-name">अजय राव</h4>
                            <p class="member-role">ग्राफिक डिजाइनर</p>
                        </div>
                    </div>
                    <div class="col" data-aos="zoom-in" data-aos-delay="600">
                        <div class="team-member-card h-100 text-center p-3">
                            <img src="site-files/img/pooja-gupta.jpg" alt="पूजा गुप्ता" class="img-fluid rounded-circle member-img mb-3">
                            <h4 class="member-name">पूजा गुप्ता</h4>
                            <p class="member-role">QA इंजीनियर</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="faq" class="faq-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">अक्सर पूछे जाने वाले प्रश्न</h2>
                <div class="row">
                    <div class="col-md-5" data-aos="fade-right" data-aos-delay="100">
                        <div class="faq-questions-list">
                            <button class="question-item active" data-target="#faq-ans-1">आप मैच-3 गेम डेवलपमेंट में क्या विशेषज्ञता रखते हैं?</button>
                            <button class="question-item" data-target="#faq-ans-2">गेम डेवलपमेंट प्रक्रिया में कितना समय लगता है?</button>
                            <button class="question-item" data-target="#faq-ans-3">क्या आप मौजूदा गेम के लिए ऑप्टिमाइजेशन सेवाएं प्रदान करते हैं?</button>
                            <button class="question-item" data-target="#faq-ans-4">क्या आप गेम के बाद सपोर्ट प्रदान करते हैं?</button>
                        </div>
                    </div>
                    <div class="col-md-7" data-aos="fade-left" data-aos-delay="200">
                        <div class="faq-answers-display">
                            <div id="faq-ans-1" class="answer-content active">
                                <h3>आप मैच-3 गेम डेवलपमेंट में क्या विशेषज्ञता रखते हैं?</h3>
                                <p>हम अवधारणा से लेकर लॉन्च तक पूर्ण मैच-3 गेम डेवलपमेंट में विशेषज्ञता रखते हैं, जिसमें गेम डिजाइन, स्तर डिजाइन, कला निर्माण, प्रोग्रामिंग, परीक्षण और अनुकूलन शामिल है।</p>
                            </div>
                            <div id="faq-ans-2" class="answer-content">
                                <h3>गेम डेवलपमेंट प्रक्रिया में कितना समय लगता है?</h3>
                                <p>समय गेम की जटिलता और दायरे पर निर्भर करता है। एक औसत मैच-3 गेम में 4 से 8 महीने लग सकते हैं, लेकिन हम आपके प्रोजेक्ट के लिए एक विस्तृत समयरेखा प्रदान करेंगे।</p>
                            </div>
                            <div id="faq-ans-3" class="answer-content">
                                <h3>क्या आप मौजूदा गेम के लिए ऑप्टिमाइजेशन सेवाएं प्रदान करते हैं?</h3>
                                <p>हाँ, हम मौजूदा मैच-3 गेम के लिए प्रदर्शन अनुकूलन, बग फिक्सिंग और नई सुविधाओं को जोड़ने जैसी सेवाएं प्रदान करते हैं ताकि उनकी दीर्घायु और खिलाड़ी जुड़ाव सुनिश्चित हो सके।</p>
                            </div>
                            <div id="faq-ans-4" class="answer-content">
                                <h3>क्या आप गेम के बाद सपोर्ट प्रदान करते हैं?</h3>
                                <p>बिल्कुल! हम लॉन्च के बाद भी निरंतर समर्थन प्रदान करते हैं, जिसमें रखरखाव, अपडेट और किसी भी नई सुविधा का एकीकरण शामिल है जिसकी आपको आवश्यकता हो सकती है।</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="testimonials" class="testimonials-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">हमारे ग्राहक क्या कहते हैं</h2>
                <div class="testimonial-cards-container row row-cols-1 row-cols-md-2 g-4">
                    <div class="col" data-aos="fade-up" data-aos-delay="100">
                        <div class="testimonial-card bg-secondary-alt p-4 h-100">
                            <div class="testimonial-rating mb-3">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <p class="testimonial-text">"Mutchoria ने हमारे गेम 'जेम क्वेस्ट सागा' को अद्भुत रूप से विकसित किया। टीम पेशेवर और अत्यधिक रचनात्मक थी। हम परिणाम से बहुत खुश हैं!"</p>
                            <p class="testimonial-author-name">- विक्रम गोयल</p>
                            <p class="testimonial-author-role">इंडी गेम स्टूडियो के सीईओ</p>
                        </div>
                    </div>
                    <div class="col" data-aos="fade-up" data-aos-delay="200">
                        <div class="testimonial-card bg-primary-alt p-4 h-100">
                            <div class="testimonial-rating mb-3">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                            </div>
                            <p class="testimonial-text">"Mutchoria के साथ काम करना एक अच्छा अनुभव था। उन्होंने हमारे विजन को समझा और एक ठोस गेम दिया। कुछ छोटे संशोधन थे, लेकिन कुल मिलाकर, हम संतुष्ट हैं।"</p>
                            <p class="testimonial-author-name">- अंजलि देशमुख</p>
                            <p class="testimonial-author-role">गेम पब्लिशर</p>
                        </div>
                    </div>
                    <div class="col" data-aos="fade-up" data-aos-delay="300">
                        <div class="testimonial-card bg-secondary-alt p-4 h-100">
                            <div class="testimonial-rating mb-3">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <p class="testimonial-text">"उनकी टीम ने 'कैंडी क्रंच मेनिया' के लिए अद्भुत स्तर डिजाइन और कलाकृति बनाई। खिलाड़ी इसे पसंद कर रहे हैं, और हम निश्चित रूप से उनके साथ फिर से काम करेंगे।"</p>
                            <p class="testimonial-author-name">- समीर खान</p>
                            <p class="testimonial-author-role">स्टार्टअप फाउंडर</p>
                        </div>
                    </div>
                    <div class="col" data-aos="fade-up" data-aos-delay="400">
                        <div class="testimonial-card bg-primary-alt p-4 h-100">
                            <div class="testimonial-rating mb-3">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                            </div>
                            <p class="testimonial-text">"Mutchoria ने हमारे प्रोजेक्ट के लिए एक अच्छा काम किया। संचार थोड़ा बेहतर हो सकता था, लेकिन अंतिम उत्पाद संतोषजनक था और हमारे उद्देश्यों को पूरा करता था।"</p>
                            <p class="testimonial-author-name">- रितु कपूर</p>
                            <p class="testimonial-author-role">गेम डेवलपर</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="contact-section py-5">
            <div class="container">
                <h2 class="text-center mb-5 section-title" data-aos="fade-up">हमसे संपर्क करें</h2>
                <div class="row">
                    <div class="col-md-7 mb-4 mb-md-0" data-aos="fade-right" data-aos-delay="100">
                        <form class="contact-form p-4 h-100" action="consultation-booked.php" method="POST">
                            <div class="mb-3 form-group">
                                <label for="name" class="form-label">आपका नाम</label>
                                <input type="text" class="form-control input-field" id="name" name="name" placeholder="आपका पूरा नाम (जैसे: रवि कुमार)" required>
                                <div class="invalid-feedback">कृपया अपना नाम दर्ज करें।</div>
                            </div>
                            <div class="mb-3 form-group">
                                <label for="email" class="form-label">आपका ईमेल</label>
                                <input type="email" class="form-control input-field" id="email" name="email" placeholder="आपका ईमेल (जैसे: your@example.com)" required>
                                <div class="invalid-feedback">कृपया एक वैध ईमेल पता दर्ज करें।</div>
                            </div>
                            <div class="mb-3 form-group">
                                <label for="subject" class="form-label">विषय</label>
                                <input type="text" class="form-control input-field" id="subject" name="subject" placeholder="विषय (जैसे: गेम डेवलपमेंट पूछताछ)" required>
                                <div class="invalid-feedback">कृपया विषय दर्ज करें।</div>
                            </div>
                            <div class="mb-4 form-group">
                                <label for="message" class="form-label">आपका संदेश</label>
                                <textarea class="form-control textarea-field" id="message" name="message" rows="5" placeholder="आपका संदेश..." required></textarea>
                                <div class="invalid-feedback">कृपया अपना संदेश दर्ज करें।</div>
                            </div>
                            <button type="submit" class="btn btn-primary submit-btn">संदेश भेजें</button>
                        </form>
                    </div>
                    <div class="col-md-5" data-aos="fade-left" data-aos-delay="200">
                        <div class="contact-info-sidebar p-4 h-100">
                            <h3 class="mb-4">अधिक जानकारी</h3>
                            <div class="contact-item mb-3">
                                <i class="fa-solid fa-location-dot me-2"></i>
                                <span>भारत</span>
                            </div>
                            <div class="embedded-map mt-4">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.8392233066!2d77.04417757367878!3d28.527252815467384!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x52c2b7fd0a22d387!2sDelhi!5e0!3m2!1sen!2sin!4v1701234567890!5m2!1sen!2sin" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer-section bg-dark text-white py-5" data-aos="fade-up">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0 newsletter-block">
                    <h4 class="mb-3">न्यूज़लेटर के लिए सदस्यता लें</h4>
                    <p>हमारे नवीनतम अपडेट और गेमिंग समाचार प्राप्त करें।</p>
                    <form action="newsletter-thankyou.php" method="POST" class="d-flex">
                        <input type="email" class="form-control input-email me-2" placeholder="आपका ईमेल" required>
                        <button type="submit" class="btn btn-primary subscribe-btn">सदस्यता लें</button>
                    </form>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 links-block">
                    <h4 class="mb-3">त्वरित लिंक</h4>
                    <ul class="list-unstyled">
                        <li><a href="privacy.php" class="footer-link">गोपनीयता नीति</a></li>
                        <li><a href="terms-of-service.php" class="footer-link">शर्तें और नियम</a></li>
                        <li><a href="legal-disclaimer.php" class="footer-link">अस्वीकरण</a></li>
                        <li><a href="cookie-consent.php" class="footer-link">कुकी नीति</a></li>
                    </ul>
                </div>
                <div class="col-md-4 logo-copyright-block">
                    <a class="d-flex align-items-center mb-3 footer-logo-wrapper" href="./">
                        <img src="site-files/img/logo.png" alt="Mutchoria Logo" class="logo img-fluid me-2">
                        <span class="site-name">Mutchoria</span>
                    </a>
                    <p class="mb-0 copyright-text">&copy; 2025 Mutchoria. सर्वाधिकार सुरक्षित।</p>
                </div>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="cookieConsentModal" tabindex="-1" aria-labelledby="cookieConsentModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cookieConsentModalLabel">कुकीज़ का उपयोग</h5>
                </div>
                <div class="modal-body">
                    <p>हम आपकी ब्राउज़िंग अनुभव को बेहतर बनाने के लिए कुकीज़ का उपयोग करते हैं। कृपया अपनी पसंद चुनें।</p>
                    <div id="cookie-settings" class="d-none">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="mandatoryCookies" checked disabled>
                            <label class="form-check-label" for="mandatoryCookies">
                                आवश्यक कुकीज़ (अनिवार्य)
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="analyticsCookies">
                            <label class="form-check-label" for="analyticsCookies">
                                एनालिटिक्स कुकीज़
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="marketingCookies">
                            <label class="form-check-label" for="marketingCookies">
                                मार्केटिंग कुकीज़
                            </label>
                        </div>
                        <button type="button" class="btn btn-primary mt-3" id="saveCookieSelectionBtn">चयन सहेजें</button>
                    </div>
                    <p class="mt-3"><a href="cookie-consent.php" target="_blank" class="cookie-policy-link">हमारी कुकी नीति पढ़ें</a></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" id="rejectCookiesBtn">अस्वीकार करें</button>
                    <button type="button" class="btn btn-secondary" id="customizeCookiesBtn">अनुकूलित करें</button>
                    <button type="button" class="btn btn-primary" id="acceptAllCookiesBtn">सभी स्वीकार करें</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="site-files/main.js"></script>
</body>
</html>