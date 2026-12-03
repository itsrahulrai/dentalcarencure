<?php
// ---- Page settings ----
// NOTE: original HTML mein title aur description dono khaali the - waise hi rakhe hain
$pageTitle = "";
$pageDesc = "";
$pageOgTitle = $pageTitle;
$pageCanon = "https://dentalcarencure.com/blog";
$currentPage = 'blog';

// ---- Page-specific JS (datepicker init - original page mein tha) ----
$extraScripts = <<<'HTML'
<script type="text/javascript">
    $(document).ready(function () {
        var nowDate = new Date();
        var today = new Date(nowDate.getFullYear(), nowDate.getMonth(), nowDate.getDate(), 0, 0, 0, 0);
        $('#date').datepicker({
            minDate: today
        });
    });
</script>
HTML;

// ---- Blog posts (sorted newest to oldest) ----
// Keys: href, image, title, date (display), datetime (<time> attribute), excerpt
// Optional 'metaClass': agar na do to default 'post-item__meta' use hota hai
$posts = [
    [
        'href' => 'delhi-air-pollution-oral-health',
        'image' => 'images/delhi-air-pollution-oral-health.jpg',
        'title' => 'Delhi`s Toxic Air: The Hidden Impact of Air Pollution on Your Teeth and Gums',
        'date' => 'November 22, 2026',
        'datetime' => '2026-11-22',
        'excerpt' => "Delhi's air pollution is no longer just a concern for our lungs. The harmful particles present in the air may also affect our oral health in ways that many people overlook",
    ],
    [
        'href' => 'tmj-pain-in-cold-weather',
        'image' => 'images/tmj-pain-in-cold-weather.jpg',
        'title' => 'TMJ Pain in Cold Weather: Causes, Symptoms and Ways to Find Relief',
        'date' => 'November 19, 2026',
        'datetime' => '2026-11-19',
        'excerpt' => "If you experience jaw pain, stiffness or discomfort during winter, you are not alone. Many people notice changes in their jaw symptoms when temperatures drop. Although cold weather does not directly cause temporomandibular joint disorders, it may coincide with increased muscle tension and discomfort in people who already experience jaw problems.",
    ],
    [
        'href' => 'dental-implant-recovery-tips',
        'image' => 'images/dental-implant-recovery-tip.jpg',
        'title' => '7 Essential Tips for a Smooth Recovery After Dental Implant Surgery',
        'date' => 'November 12, 2026',
        'datetime' => '2026-11-12',
        'excerpt' => "Getting a dental implant is an important step towards restoring your smile, but proper aftercare plays an equally important role in healing. Whether you have received a single implant or multiple implants, following the right precautions can help protect the surgical area.",
    ],
    [
        'href' => 'bleeding-gums-when-brushing',
        'image' => 'images/bleeding-gums-when-brushing.jpg',
        'title' => 'Bleeding Gums When Brushing: Causes, Treatment and Prevention',
        'date' => 'November 6, 2026',
        'datetime' => '2026-11-06',
        'excerpt' => "Noticing blood on your toothbrush while brushing can be worrying, especially when you do not feel any pain. However, bleeding gums are not something you should ignore. They may indicate gum inflammation, plaque buildup or an early stage of gum disease.",
    ],
    [
        'href' => 'why-do-my-gums-bleed-when-i-brush',
        'image' => 'images/why-do-my-gums-bleed-when-i-brush.jpg',
        'title' => 'Why Do My Gums Bleed When I Brush? Causes, Treatments, and Prevention Tips',
        'date' => 'October 30, 2026',
        'datetime' => '2026-10-30',
        'excerpt' => "You rinse, spit, and there's a pink streak in the sink. Most of us look away and carry on. Please don't. Why do my gums bleed when I brush? Dentists get asked this all the time, and the short answer is that healthy gums don't bleed when you brush.",
    ],
    [
        'href' => 'do-wisdom-teeth-always-need-to-be-removed',
        'image' => 'images/do-wisdom-teeth-always-need-to-be-removed.jpg',
        'title' => 'Do Wisdom Teeth Always Need To Be Removed?',
        'date' => 'October 23, 2026',
        'datetime' => '2026-10-23',
        'excerpt' => "Short answer: no. Plenty of people keep all four wisdom teeth for life without a single problem, and a healthy tooth that isn’t bothering anyone doesn’t need rescuing. But “no” isn’t the whole story. Some wisdom teeth do cause real trouble, and wisdom tooth removal is the right fix for those. ",
    ],
    [
        'href' => 'why-are-my-teeth-yellow',
        'image' => 'images/why-are-my-teeth-yellow.jpg',
        'title' => 'Why Are My Teeth Yellow? Common Causes, Treatments, and Prevention Tips',
        'date' => 'October 11, 2026',
        'datetime' => '2026-10-11',
        'excerpt' => "You brush twice a day, floss when you remember, and still your smile looks a shade warmer than you’d like. If you keep wondering why are my teeth yellow, you’re far from alone.",
    ],
    [
        'href' => 'smile-makeover-before-wedding',
        'image' => 'images/smile-makeover-before-wedding.jpg',
        'title' => 'Smile Makeover Before Wedding: A Realistic Timeline for Your Perfect Wedding-Day Smile',
        'date' => 'October 5, 2026',
        'datetime' => '2026-10-05',
        'excerpt' => "Indian weddings rarely have just one big day. There may be a roka, engagement, haldi, mehendi, sangeet, wedding and reception—and a camera seems to appear at every function.",
    ],
    [
        'href' => 'how-long-does-a-dental-implant-take',
        'image' => 'images/how-long-does-a-dental-implant-take.jpg',
        'title' => 'How Long Does a Dental Implant Take From Start to Finish?',
        'date' => 'September 28, 2026',
        'datetime' => '2026-09-28',
        'excerpt' => "If you are considering a dental implant, one of the first questions you will probably ask is: how long does a dental implant take? The honest answer is that there is no single timeline for everyone.",
    ],
    [
        'href' => 'what-to-eat-before-a-dental-appointment',
        'image' => 'images/what-to-eat-before-a-dental-appointment.jpg',
        'title' => 'What to Eat Before a Dental Appointment: Foods to Choose & Avoid',
        'date' => 'September 21, 2026',
        'datetime' => '2026-09-21',
        'excerpt' => "If you are wondering what to eat before a dental appointment, the good news is that you usually do not need to overthink it.For a routine dental examination or cleaning, most people can eat normally unless their dentist has given different instructions.",
    ],
    [
        'href' => 'bone-health-for-dental-implants',
        'image' => 'images/bone-health-for-dental-implants.jpg',
        'title' => 'Why Bone Health Matters Before Getting Dental Implants',
        'date' => 'September 14 , 2026',
        'datetime' => '2026-09-14',
        'excerpt' => "If you are considering dental implants, the conversation should not start and end with the replacement tooth. The foundation underneath it matters just as much. Bone health for dental implants plays an important role in determining whether an implant has enough support for proper placement and healing.",
    ],
    [
        'href' => 'can-a-cracked-tooth-be-saved-with-a-root-canal',
        'image' => 'images/can-a-cracked-tooth-be-saved-with-a-root-canal.jpg',
        'title' => 'Can a Cracked Tooth Be Saved With Root Canal Treatment?',
        'date' => 'September 7 , 2026',
        'datetime' => '2026-09-07',
        'excerpt' => "If you have a cracked tooth, the first question is usually simple: can a cracked tooth be saved with a root canal? Sometimes, yes. But a root canal cannot repair the crack itself. It treats damage or infection inside the tooth, while the remaining tooth structure must still be strong enough to restore and protect.",
    ],
    [
        'href' => 'can-you-eat-after-getting-a-crown',
        'image' => 'images/can-you-eat-after-getting-a-crown.jpg',
        'title' => 'Can You Eat After Getting a Crown? What to Eat, When to Eat & Foods to Avoid',
        'date' => 'August 21, 2026',
        'datetime' => '2026-08-21',
        'metaClass' => 'post-item_meta',
        'excerpt' => "Getting a dental crown can make a damaged tooth feel protected again, but one question often comes immediately after the appointment: can you eat after getting a crown?",
    ],
    [
        'href' => 'dental-implant-vs-dental-bridge',
        'image' => 'images/dental-implant-vs-dental-bridge.jpg',
        'title' => 'Dental Implant vs Dental Bridge: Which Tooth Replacement Option Is Better?',
        'date' => 'August 21, 2026',
        'datetime' => '2026-08-21',
        'metaClass' => 'post-item_meta',
        'excerpt' => "Losing a tooth can leave you with a surprisingly long list of questions. Should you replace it? Is a bridge enough? Is an implant worth the extra time?",
    ],
    [
        'href' => 'signs-you-may-need-a-root-canal',
        'image' => 'images/how-do-you-know-if-you-need-a-root-canal.jpg',
        'title' => 'How Do You Know If You Need a Root Canal? 10 Warning Signs ',
        'date' => 'August 21, 2026',
        'datetime' => '2026-08-21',
        'metaClass' => 'post-item_meta',
        'excerpt' => "A toothache can be hard to ignore, especially when it starts ruining your meals, keeps you awake at night, or makes you think twice before taking a sip of hot coffee.",
    ],
    [
        'href' => 'root-canal-vs-tooth-extraction',
        'image' => 'images/root-canal-vs-extraction.jpg',
        'title' => 'Root Canal vs Tooth Extraction: Which Is Better for a Damaged Tooth?',
        'date' => 'August 21, 2026',
        'datetime' => '2026-08-21',
        'metaClass' => 'post-item_meta',
        'excerpt' => "When a damaged tooth starts hurting, most people want the same thing: make it stop. But there can be more than one way to deal with the problem.",
    ],
    [
        'href' => 'why-do-teeth-wear-down',
        'image' => 'images/why-do-teeth-wear-down-causes-symptoms-prevention-dental-care-n-cure.jpg.jpeg',
        'title' => 'Why Do Teeth Wear Down? ',
        'date' => 'July 15, 2026',
        'datetime' => '2026-07-15',
        'metaClass' => 'post-item_meta',
        'excerpt' => "If you have ever looked in the mirror and thought your teeth look shorter than before, you are not imagining things. Many people searching for why do teeth wear down are actually noticing early signs of enamel loss or bite-related stress.",
    ],
    [
        'href' => 'can-tmj-disorder-cause-headaches-and-migraines',
        'image' => 'images/tmj-disorder-headaches-migraines-dental-care-n-cure.jpg.jpeg',
        'title' => 'Can TMJ Disorder Cause Headaches and Migraines? ',
        'date' => 'July 14, 2026',
        'datetime' => '2026-07-14',
        'metaClass' => 'post-item_meta',
        'excerpt' => "TMJ disorder, headaches and migraines are more connected than most people realize. Many patients keep treating headaches for years without knowing the real root cause is in the jaw joint. At Dental Care 'N' Cure, we often see patients walking in suffering from chronic headaches, only to discover that the real issue is related to the temporomandibular joint disorder (TMJ).",
    ],
    [
        'href' => 'first-dental-appointment-delhi-preparation-what-to-expect',
        'image' => 'images/first-dental-appointment-delhi-preparation-what-to-expect.png',
        'title' => 'How to Prepare for the First Dental Appointment in Delhi – Here’s What to Expect',
        'date' => 'May 17, 2026',
        'datetime' => '2026-05-17',
        'excerpt' => "Your first dental appointment in Delhi usually includes a complete oral checkup to examine teeth and gums properly. Dentists may suggest X-rays to detect hidden issues, while professional cleaning helps remove plaque and stains. Patients should share medical history and discuss concerns openly to receive suitable treatment and maintain better oral health.",
    ],
    [
        'href' => 'how-to-choose-dental-clinic-for-international-patients',
        'image' => 'images/how-to-choose-dental-clinic-for-international-patients.jpg',
        'title' => 'How to Choose the Best Dental Clinic for International Patients Traveling Abroad',
        'date' => 'May 07, 2026',
        'datetime' => '2026-05-07',
        'excerpt' => "Choosing the best dental clinic abroad requires careful research to ensure safe, affordable, and high-quality treatment. Patients should check the clinic’s certifications, dentist experience, and advanced technology like digital scans and modern equipment. Reading verified reviews, comparing treatment plans, and confirming hygiene standards can also help avoid risks and ensure better long-term results.",
    ],
    [
        'href' => 'dental-care-in-india-for-usa-patients',
        'image' => 'images/dental-care-in-india-for-usa-patients1.jpg',
        'title' => 'Dental Care in India for USA Patients, NRIs & Tourists',
        'date' => 'April 22, 2026',
        'datetime' => '2026-04-22',
        'excerpt' => "Dental care in India offers high-quality and cost-effective treatments for USA patients, NRIs, and international tourists. From routine check-ups and teeth whitening to advanced procedures like dental implants, crowns, and full smile makeovers, patients receive world-class care.",
    ],
    [
        'href' => 'types-of-teeth-and-their-functions',
        'image' => 'images/types-of-teeth-and-their-functions.jpg',
        'title' => '4 Types of Teeth & Their Functions',
        'date' => 'April 22, 2026',
        'datetime' => '2026-04-22',
        'excerpt' => "The human mouth contains four main types of teeth, each designed for a specific function in the chewing process. Incisors are sharp and used for cutting food, while canines help in tearing tougher items.Premolars assist in crushing and grinding, and molars perform the main task of grinding food into smaller pieces for easy digestion.",
    ],
    [
        'href' => 'invisalign-treatment-plan',
        'image' => 'images/invisalign-treatment-plan.jpg',
        'title' => 'Invisalign treatment plan',
        'date' => 'March 27, 2026',
        'datetime' => '2026-03-27',
        'excerpt' => "An Invisalign treatment plan is a customized process designed to straighten your teeth using clear, removable aligners. The treatment begins with a detailed dental examination and digital scan of your teeth to create a precise 3D model.",
    ],
    [
        'href' => 'is-smile-makeover-permanent-how-long-does-it-last',
        'image' => 'images/is-smile-makeover-permanent-how-long-does-it-last.jpg',
        'title' => 'Is Smile Makeover Permanent? Duration, Results & Longevity Explained',
        'date' => 'March 27, 2026',
        'datetime' => '2026-03-27',
        'excerpt' => "A smile makeover can dramatically improve the appearance of your teeth using treatments like veneers, teeth whitening, dental crowns, or orthodontics. While some procedures provide long-lasting or permanent results, the overall longevity of a smile makeover depends on the type of treatment, oral hygiene, and lifestyle habits.",
    ],
    [
        'href' => 'best-invisalign-dentist-paschim-vihar',
        'image' => 'images/blog_img4.jpg',
        'title' => 'Best Invisalign Dentist Paschim Vihar',
        'date' => 'March 17, 2026',
        'datetime' => '2026-03-17',
        'excerpt' => "Looking for the best Invisalign dentist in Paschim Vihar? Get expert guidance, advanced clear aligner treatment, and a confident smile makeover tailored just for you.",
    ],
    [
        'href' => 'expert-tmj-disorder-treatment-in-paschim-vihar',
        'image' => 'images/blog_img5.jpg',
        'title' => 'Expert TMJ Disorder Treatment in Paschim Vihar',
        'date' => 'March 17, 2026',
        'datetime' => '2026-03-17',
        'excerpt' => "Experiencing jaw pain, headaches, or clicking sounds while chewing? Get expert TMJ disorder treatment in Paschim Vihar with advanced diagnosis and personalized care to relieve pain and restore comfort.",
    ],
    /* ---- Purane posts (original HTML mein commented-out the) ----
    [
        'href'     => 'secrets-to-cavity-free-mouth',
        'image'    => 'images/blog_img1.jpg',
        'title'    => 'Secrets to cavity free mouth !',
        'date'     => 'March 22, 2022',
        'datetime' => '2022-02-14T20:24:54+00:00',
        'excerpt'  => "Although most babies don't have any teeth until about six months of age a daily cleaning in infancy will get your child accustomed to the process...",
    ],
    [
        'href'     => '#',
        'image'    => 'images/blog_img2.jpg',
        'title'    => 'Fruit Juice Can Harm Your Teeth?',
        'date'     => 'january 14, 2022',
        'datetime' => '2022-02-14T20:24:54+00:00',
        'excerpt'  => "Is drinking fruit juice bad for your teeth? Find out how you and you children can enjoy fruit....",
    ],
    [
        'href'     => '#',
        'image'    => 'images/blog_img3.jpg',
        'title'    => 'Is Hard Seltzer Bad for Your Teeth?',
        'date'     => 'February 4, 2022',
        'datetime' => '2022-02-14T20:24:54+00:00',
        'excerpt'  => "Are hard seltzers really harmful to your teeth? Dr. Mansi Arora Punia teaches what you can do to keep your smile healthy....",
    ],
    */
];
include 'includes/header.php';

?>

<!-- Page Banner -->
<div class="page-banner about-banner container-fluid no-padding">
    <!-- Container -->
    <div class="container">
        <h1>Blog</h1>
        <p>Explore helpful articles, dental tips, and the latest insights from the experts at <b>Dental Care N Cure</b>.
        </p>
    </div><!-- Container /- -->
    <!-- Shape -->
    <div class="banner-shape container-fluid no-padding">
        <div class="col-md-6 col-sm-6 col-xs-6 shape-left no-padding">
            <div class="left-shape-blue">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon2" clipPathUnits="objectBoundingBox">
                        <polygon points="0 0, 0 100, 120 100, 0 0"></polygon>
                    </clipPath>
                </svg>
            </div>
            <div class="left-shape">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon1" clipPathUnits="objectBoundingBox">
                        <polygon points="0 0, 0 100, 100 100, 0 0"></polygon>
                    </clipPath>
                </svg>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-6 shape-right no-padding">
            <div class="right-shape-blue">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon3" clipPathUnits="objectBoundingBox">
                        <polygon points="1 0.2, 0 1, 0 0.835, 1 0"></polygon>
                    </clipPath>
                </svg>
            </div>
            <div class="right-shape">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon4" clipPathUnits="objectBoundingBox">
                        <polygon points="1 0, 0 1, 100 100, 100 0"></polygon>
                    </clipPath>
                </svg>
            </div>
        </div>
    </div><!-- Shape -->
</div><!-- Page Banner /- -->

<!-- Who We Are -->
<!-- Who We Are /- -->
<div class="container-fluid no-paddding who-we-are blogbg">
    <!-- Container -->
    <div class="container">
        <div class="who-we-are-block">
            <!-- Section Header -->
            <div class="section-header">

                <div class="container-fluid no-paddding team-section " data-aos="fade-up">
                    <div class="container">
                        <div class="section-header2">
                            <h3>
                                Our Latest Blog
                            </h3>

                        </div>

                        <section class="posts-listing">

                            <?php foreach ($posts as $p): ?>
                                <?php $metaClass = $p['metaClass'] ?? 'post-item__meta'; ?>
                                <article class="post-item">
                                    <a class="post-item__inner" href="<?= $p['href'] ?>">

                                        <div class="post-item__thumbnail-wrapper">
                                            <div class="post-item__thumbnail"
                                                style="background-image:url(<?= $p['image'] ?>);">
                                            </div>

                                        </div>

                                        <div class="post-item__content-wrapper">
                                            <h2 class="post-item__title heading-size-4"><span><?= $p['title'] ?></span></h2>


                                            <div class="post-item__metas">
                                                <time class="<?= $metaClass ?> <?= $metaClass ?>--date"
                                                    datetime="<?= $p['datetime'] ?>"><?= $p['date'] ?></time>

                                            </div>

                                            <div class="post-item__excerpt">
                                                <?= $p['excerpt'] ?>
                                            </div>

                                            <div class="post-item__read-more-wrapper">
                                                <p class="post-item__read-more">Read more</p>
                                            </div>

                                        </div>

                                    </a>
                                </article>
                            <?php endforeach; ?>

                        </section>
                    </div>
                </div>


            </div><!-- Section Header /- -->

        </div>
    </div><!-- Container /- -->
</div>
<!-- Service Section -->
<div id="service-section" class="container-fluid no-padding service-section service-section2">
    <!-- Container -->
    <div class="container">
        <!-- Row -->
        <div class="row">
        </div>
    </div>
</div>

    <?php include 'includes/footer.php'; ?>
