-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 06, 2026 at 05:36 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pet49295_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

DROP TABLE IF EXISTS `abouts`;
CREATE TABLE IF NOT EXISTS `abouts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` enum('about','home','footer','conditions') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'about',
  `title` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `text` longtext COLLATE utf8mb3_persian_ci,
  `pic` text COLLATE utf8mb3_persian_ci,
  `text1` text COLLATE utf8mb3_persian_ci,
  `text2` text COLLATE utf8mb3_persian_ci,
  `text3` text COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `type`, `title`, `text`, `pic`, `text1`, `text2`, `text3`, `created_at`, `updated_at`) VALUES
(1, 'about', 'فروشگاه آنلاین هاپو لند', '<p>ما در هاپو لند با عشق و علاقه فراوان تلاش می&zwnj;کنیم تا بهترین و باکیفیت&zwnj;ترین محصولات را برای پت&zwnj;های دلبند شما فراهم کنیم. از غذاهای خشک و مرطوب مغذی گرفته تا اسباب&zwnj;بازی&zwnj;های هیجان&zwnj;انگیز، قلاده&zwnj;های زیبا، باکس&zwnj;های حمل امن و مکمل&zwnj;های تقویتی استاندارد، همه چیز در هاپو لند برای سلامتی و شادی فرشته&zwnj;های کوچک شما آماده شده است. تیم پشتیبانی ما همواره آماده راهنمایی شما برای انتخاب بهترین&zwnj;هاست تا تجربه&zwnj;ای لذت&zwnj;بخش از خرید آنلاین برای شما و حیوان خانگی&zwnj;تان رقم بخورد. هدف ما دیدن دم تکان دادن&zwnj;های شاد و شنیدن صدای خرخر رضایت پت&zwnj;های دوست&zwnj;داشتنی شماست.</p>\r\n', NULL, NULL, NULL, NULL, NULL, '2026-07-21 10:31:21'),
(2, 'footer', 'About Us', '<p>ما در هاپو لند با عشق و انرژی، بهترین غذاها، اسباب&zwnj;بازی&zwnj;ها و لوازم مراقبتی را برای فرشته&zwnj;های پشمالوی شما فراهم کرده&zwnj;ایم. هدف ما سلامت، شادابی و تکان خوردن دم رفقای کوچک شماست! تجربه&zwnj;ای امن و سریع از خرید آنلاین را با ما داشته باشید.</p>\r\n', NULL, NULL, NULL, NULL, NULL, '2026-07-21 10:31:01'),
(3, 'home', 'About us', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-02 08:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `ads`
--

DROP TABLE IF EXISTS `ads`;
CREATE TABLE IF NOT EXISTS `ads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `short_text` text COLLATE utf8mb3_persian_ci,
  `pic` text COLLATE utf8mb3_persian_ci,
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `seen` int DEFAULT '0',
  `link` text COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

DROP TABLE IF EXISTS `attributes`;
CREATE TABLE IF NOT EXISTS `attributes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `sort` int DEFAULT '1000',
  `use_in_variant` enum('yes','no') COLLATE utf8mb4_unicode_ci DEFAULT 'no',
  `show_in_filter` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'no',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `title`, `status`, `sort`, `use_in_variant`, `show_in_filter`, `created_at`, `updated_at`) VALUES
(2, 'وزن', 'active', 1, 'yes', 'yes', '2026-06-27 04:19:46', '2026-07-28 09:23:05'),
(3, 'قلاده', 'active', 4, 'no', 'yes', '2026-07-19 02:08:15', '2026-07-21 07:58:55'),
(4, 'کشور سازنده', 'active', 3, 'no', 'yes', '2026-07-19 02:08:45', '2026-07-20 03:55:22'),
(5, 'رنگ', 'active', 2, 'no', 'yes', '2026-07-19 02:09:56', '2026-07-28 09:23:27'),
(7, 'ابعاد', 'active', 5, 'no', 'yes', '2026-07-28 08:02:51', '2026-07-28 09:24:36');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_items`
--

DROP TABLE IF EXISTS `attribute_items`;
CREATE TABLE IF NOT EXISTS `attribute_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `attribute_id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attribute_items_attribute_id_foreign` (`attribute_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_items`
--

INSERT INTO `attribute_items` (`id`, `attribute_id`, `title`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '600 گرم', 'active', '2026-06-27 11:27:41', '2026-06-27 11:27:41'),
(2, 2, '1 کیلویی', 'active', '2026-07-19 02:13:11', '2026-07-21 08:19:33'),
(3, 2, '2 کیلویی', 'active', '2026-07-19 02:14:15', '2026-07-21 09:03:02'),
(4, 2, '400 گرمی', 'active', '2026-07-19 02:15:34', '2026-07-19 02:15:34'),
(5, 4, 'ایران', 'active', '2026-07-19 04:50:35', '2026-07-19 04:50:35'),
(6, 4, 'امریکا', 'active', '2026-07-19 04:50:48', '2026-07-19 04:50:48'),
(16, 7, '۳۶x۱۱x۶۴ سانتی‌متر', 'active', '2026-07-28 08:06:12', '2026-07-28 08:06:12'),
(8, 4, 'ایتالیا', 'active', '2026-07-19 04:51:27', '2026-07-19 04:51:27'),
(9, 5, 'مشکی', 'active', '2026-07-19 04:51:49', '2026-07-19 05:00:30'),
(10, 5, 'سفید', 'active', '2026-07-19 05:00:46', '2026-07-19 05:00:46'),
(11, 5, 'قرمز', 'active', '2026-07-19 05:01:07', '2026-07-19 05:01:07'),
(12, 5, 'آبی', 'active', '2026-07-19 05:01:18', '2026-07-19 05:01:18'),
(13, 3, 'لارج', 'active', '2026-07-19 05:01:52', '2026-07-19 05:01:52'),
(14, 3, 'اسمال', 'active', '2026-07-19 05:02:02', '2026-07-19 05:02:02'),
(15, 3, 'دو ایکس لارج', 'active', '2026-07-19 05:02:15', '2026-07-19 05:02:15'),
(17, 7, '4۶x۱۱x۶۴ سانتی‌متر', 'pending', '2026-07-28 08:06:29', '2026-07-28 08:06:29'),
(18, 7, '60x۱۱x۶0 سانتی‌متر', 'pending', '2026-07-28 08:06:47', '2026-07-28 08:06:47');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
CREATE TABLE IF NOT EXISTS `banners` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `type` enum('index_1','index_2') CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'index_1',
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `seen` int DEFAULT '0',
  `link` text COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `type`, `status`, `seen`, `link`, `created_at`, `updated_at`) VALUES
(2, 'banner1', 'index_1', 'active', 0, NULL, '2026-07-22 11:26:26', '2026-07-22 11:26:26'),
(3, 'banner2', 'index_1', 'active', 0, NULL, '2026-07-22 11:26:54', '2026-07-22 11:26:54'),
(4, 'banner2', 'index_2', 'active', 0, NULL, '2026-07-23 03:53:51', '2026-07-23 03:54:03'),
(5, 'banner2', 'index_2', 'active', 0, NULL, '2026-07-23 03:54:35', '2026-07-23 03:54:35');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` enum('article','news') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'article',
  `title` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `text` longtext COLLATE utf8mb3_persian_ci,
  `excerpt` text CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci,
  `category_id` int DEFAULT NULL,
  `author_id` int DEFAULT NULL,
  `author` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `seen` int NOT NULL DEFAULT '0',
  `sort` int DEFAULT '1000',
  `seo_key_word` text CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci,
  `seo_description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci,
  `seo_title` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `slug` varchar(199) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `type`, `title`, `text`, `excerpt`, `category_id`, `author_id`, `author`, `seen`, `sort`, `seo_key_word`, `seo_description`, `seo_title`, `status`, `slug`, `published_at`, `created_at`, `updated_at`) VALUES
(2, 'article', 'راهنمای جامع خرید غذای خشک برای سگ‌های نژاد کوچک (پامرانین، شیتزو، پودل)', '<h1><strong><span style=\"font-size:16px\">اهمیت تغذیه اختصاصی برای سگ&zwnj;های نژاد کوچک</span></strong></h1>\n\n<p>سگ&zwnj;های نژاد کوچک مثل پامرانین، شیتزو، پودل و تریر، با وجود جثه نقلی و کوچکشون، انرژی بسیار بالایی دارن! شاید براتون جالب باشه که بدونید متابولیسم (سوخت و ساز) بدن یک سگ نژاد کوچک، بسیار سریع&zwnj;تر از یک سگ نژاد بزرگ مثل ژرمن شپرد کار می&zwnj;کنه. به همین دلیل، اون&zwnj;ها به غذایی نیاز دارن که در حجم کم، کالری و پروتئین بالایی رو به بدنشون برسونه. علاوه بر این، فک و دندان&zwnj;های این فرشته&zwnj;های کوچولو ظریف&zwnj;تره، پس سایز دانه&zwnj;های غذای خشک (Kibble) باید کاملاً متناسب با دهان اون&zwnj;ها طراحی شده باشه تا به راحتی جویده بشه.</p>\n\n<p>اگه به سگ نژاد کوچکتون غذای مخصوص نژاد بزرگ بدید، نه تنها جویدن براش سخت و دردناک میشه، بلکه ممکنه دچار سوءتغذیه یا مشکلات گوارشی بشه. برندهای معتبر جهانی مثل رویال کنین (Royal Canin) و رفلکس (Reflex) لاین&zwnj;های اختصاصی به نام Mini یا Small Breed دارن که فرمولاسیونشون دقیقاً برای همین فسقلی&zwnj;های پرانرژی ساخته شده.</p>\n\n<p>&nbsp;</p>\n\n<h2>ترکیبات طلایی در غذای سگ&zwnj;های عروسکی</h2>\n\n<p>یکی از مهم&zwnj;ترین فاکتورها در انتخاب غذای این فرشته&zwnj;های کوچک، توجه به جدول ارزش غذایی درج شده پشت بسته&zwnj;بندی است. یک غذای خشک پرمیوم و باکیفیت باید حاوی پروتئین حیوانی مرغوب (مثل گوشت مرغ، بره یا ماهی قزل&zwnj;آلا) باشه. همچنین وجود اسیدهای چرب امگا ۳ و امگا ۶ برای حفظ درخشش و لطافت موهای بلند سگ&zwnj;هایی مثل شیتزو و پامرانین به&zwnj;شدت ضروریه. علاوه بر این، چون این نژادها مستعد تشکیل جرم دندانی (تارتار) هستن، بافت ترد غذای خشک و وجود کلسیم چلاتور در ترکیبات غذا، مثل یک مسواک طبیعی عمل می&zwnj;کنه و جلوی پوسیدگی دندان&zwnj;ها رو می&zwnj;گیره.</p>\n\n<p>&nbsp;</p>\n\n<h2>سلامت گوارش و هضم آسان</h2>\n\n<p>معده سگ&zwnj;های نژاد کوچک معمولاً حساس&zwnj;تره. استفاده از پروتئین&zwnj;های با قابلیت هضم بسیار بالا (L.I.P) و فیبرهای متعادل (مثل پسیلیوم و تفاله چغندر قند) در برندهای معتبر، کمک می&zwnj;کنه تا سگ شما دچار یبوست یا اسهال نشه. همچنین وجود پروبیوتیک&zwnj;ها باعث تقویت فلور روده میشه که نتیجه&zwnj;اش مدفوع خوش&zwnj;فرم&zwnj;تر و با بوی کمتره! پس اگر پاپیتون زیاد نفخ می&zwnj;کنه یا مدفوع شلی داره، وقتشه که برند غذای خشکش رو با مشورت دامپزشک تغییر بدید.</p>\n\n<p>&nbsp;</p>\n\n<h2>معرفی بهترین برندهای بازار ایران برای نژادهای کوچک</h2>\n\n<p>بدون شک&nbsp;<strong>رویال کنین مینی ادالت (Royal Canin Mini Adult)</strong>&nbsp;یکی از پادشاهان بلامنازع این دسته&zwnj;بندی محسوب میشه که هم خوش&zwnj;خوراکه و هم دقیقاً نیازهای این نژادها رو پوشش میده. اگر به دنبال گزینه&zwnj;های مقرون&zwnj;به&zwnj;صرفه&zwnj;تر اما باکیفیت هستید، برند آلمانی&nbsp;<strong>جوسرا (Josera) مدل مینی&zwnj;ول (Miniwell)</strong>&nbsp;و برند ترکیه&zwnj;ای&nbsp;<strong>رفلکس پلاس (Reflex Plus) نژاد کوچک</strong>&nbsp;انتخاب&zwnj;های بی&zwnj;نظیری هستن. این غذاها سرشار از ویتامین هستن و به خاطر عطر خوبی که دارن، حتی بدغذاترین سگ&zwnj;ها (که بین نژادهای کوچک خیلی رایجه!) دست رد به سینه&zwnj;شون نمی&zwnj;زنن.</p>\n\n<p>&nbsp;</p>\n\n<h2>میزان مصرف و جلوگیری از چاقی</h2>\n\n<p>با وجود اینکه نژادهای کوچک متابولیسم بالایی دارن، اما اگر داخل آپارتمان باشن و فعالیت فیزیکی کمی داشته باشن، به&zwnj;شدت مستعد چاقی هستن! چاقی در این سگ&zwnj;ها به مفاصل زانو و ستون فقراتشون فشار شدیدی میاره. حتماً به جدول میزان مصرف روزانه (Feeding Guide) روی پاکت غذا دقت کنید. حجم غذا باید بر اساس وزن ایده&zwnj;آل و میزان فعالیت سگتون اندازه&zwnj;گیری بشه. پیشنهاد می&zwnj;کنیم غذای روزانه رو به دو یا سه وعده کوچکتر تقسیم کنید تا قند خون پتتون در طول روز ثابت بمونه.</p>\n\n<p>&nbsp;</p>\n\n<h3>جمع بندی هاپویی</h3>\n\n<h3>انتخاب غذای مناسب، سرمایه&zwnj;گذاری روی طول عمر، شادابی و سلامت فرشته پشمالوی شماست. همیشه سعی کنید غذایی رو انتخاب کنید که متناسب با سن (توله، بالغ، مسن) و نژاد (کوچک) سگتون باشه. اگر برای تغییر برند غذای سگتون نیاز به راهنمایی دارید، پشتیبان&zwnj;های عاشق پت ما در هاپو لند همیشه در کنارتون هستن!</h3>\n\n<p>&nbsp;</p>\n\n<h3>سوالات متداول صاحبان پت</h3>\n\n<p><strong>آیا می&zwnj;تونم غذای توله سگ رو به سگ بالغ نژاد کوچکم بدم؟</strong>&nbsp;خیر! غذای توله&zwnj;سگ&zwnj;ها (Puppy) چربی و کالری بسیار بالایی داره و مصرف مداوم اون توسط سگ بالغ باعث چاقی مفرط و مشکلات کبدی میشه.</p>\n\n<p><strong>سگ من خیلی بدغذاست و فقط مرغ پخته می&zwnj;خوره، چه کار کنم؟</strong>&nbsp;مرغ پخته به تنهایی تمام ویتامین&zwnj;های لازم رو نداره. سعی کنید غذای خشک رو با کمی آب مرغ بدون ادویه، یا مقداری پوچ و کنسرو مخصوص سگ ترکیب کنید تا عطرش بیشتر بشه و کم&zwnj;کم به غذای خشک عادت کنه.</p>\n', '<h1><strong><span style=\"font-size:16px\">اهمیت تغذیه اختصاصی برای سگ&zwnj;های نژاد کوچک</span></strong></h1>\r\n\r\n<p>سگ&zwnj;های نژاد کوچک مثل پامرانین، شیتزو، پودل و تریر، با وجود جثه نقلی و کوچکشون، انرژی بسیار بالایی دارن! شاید براتون جالب باشه که بدونید متابولیسم (سوخت و ساز) بدن یک سگ نژاد کوچک، بسیار سریع&zwnj;تر از یک سگ نژاد بزرگ مثل ژرمن شپرد کار می&zwnj;کنه. به همین دلیل، اون&zwnj;ها به غذایی نیاز دارن که در حجم کم، کالری و پروتئین بالایی رو به بدنشون برسونه. علاوه بر این، فک و دندان&zwnj;های این فرشته&zwnj;های کوچولو ظریف&zwnj;تره، پس سایز دانه&zwnj;های غذای خشک (Kibble) باید کاملاً متناسب با دهان اون&zwnj;ها طراحی شده باشه تا به راحتی جویده بشه.</p>\r\n', 1, 1, 'developer', 12, 1, 'غذای خشک,,سگ‌های نژاد کوچک,,پامرانین، شیتزو، پودل', 'راهنمای جامع خرید غذای خشک برای سگ‌های نژاد کوچک (پامرانین، شیتزو، پودل)', 'خرید غذای خشک برای سگ‌ها', 'active', 'dog', NULL, '2026-07-22 03:41:21', '2026-08-05 15:09:53'),
(3, 'article', 'همه چیز در مورد گربه ها', '<p dir=\"RTL\">تخمین زده می شود که حدود 720 میلیون گربه خانگی و یا بی سرپرست در سراسر جهان وجود دارد. تصور می&zwnj;شود این گربه&zwnj;سانان بازیگوش برای اولین بار در حدود 7500 سال قبل از میلاد اهلی شده&zwnj;اند و امروزه به یکی از اعضای محبوب خانواده&zwnj;ها در سراسر جهان تبدیل شده&zwnj;اند. شخصیت اسرارآمیز و ظاهر شایان ستایش گربه&zwnj;ها سبب شده تا از آن&zwnj;ها به&zwnj;عنوان یک حیوان خانگی فوق العاده محبوب یاد &zwnj;شود. اما هنوز چیزهای زیادی وجود دارند که ما درباره این حیوانات بامزه و بازیگوش نمی&zwnj;دانیم. در این مقاله به بررسی همه چیز در مورد گربه ها می&zwnj;پردازیم. مطالبی که در این مقاله خواهید خواند به شرح زیر است:</p>\r\n\r\n<ul dir=\"rtl\">\r\n	<li>تاریخچه رابطه گربه ها با انسان</li>\r\n	<li>اهلی کردن گربه ها</li>\r\n	<li>معرفی انواع نژادهای گربه</li>\r\n	<li>نگاهی دقیق&zwnj;تر به گربه&zwnj;های خیابانی</li>\r\n	<li>آیا کودکان در ارتباط با حیوانات خانگی ایمن هستند؟</li>\r\n	<li>در هوای سرد چگونه از حیوان خانگی خود مراقبت کنیم؟</li>\r\n	<li>لیزر بازی با گربه، آری یا نه؟</li>\r\n	<li>آیا گربه ها دید در شب دارند؟</li>\r\n</ul>\r\n\r\n<h2 dir=\"RTL\"><strong>تاریخچه رابطه گربه ها با انسان</strong></h2>\r\n\r\n<p dir=\"RTL\">محققان اخیراً کشف کردند که در منطقه بین&zwnj;النهرین و ترکیه و در جزیره قبرس در دریای مدیترانه، گربه&zwnj;ها هزاران سال قبل از اینکه در مصر وجود داشته باشند، در میان مردم زندگی می کردند. &nbsp;مصریان باستان از چهار هزار سال پیش شروع به اهلی کردن گربه وحشی آفریقایی کردند. در مصر باستان، مردم معتقد بودند که گربه&zwnj;ها جادویی، الهی و خداگونه هستند. در واقع مصریان باستان الهه گربه&zwnj;سانان به نام &laquo;باستت&raquo; را می پرستیدند که به صورت نیمه گربه و نیمه زن به تصویر کشیده می&zwnj;شد.</p>\r\n\r\n<p dir=\"RTL\">در حدود سه هزار سال قبل از میلاد مسیح، مردم چین شروع به اهلی کردن گربه کردند. در طول سلسله سونگ (960-1279)، مردم گربه&zwnj;ها را به عنوان حیوانات خانگی وفادار گرامی می&zwnj;داشتند. هنرمندان آن&zwnj;ها را در نقاشی&zwnj;ها و مجسمه&zwnj;ها به تصویر می&zwnj;کشیدند. فرهنگ چینی گربه را نماد خوش شانسی می&zwnj;دانست. در طول قرون وسطی، بسیاری از مردم گربه&zwnj;ها را شیطانی می&zwnj;دانستند و آن&zwnj;ها را با تاریکی و جادو مرتبط می&zwnj;کردند. در نتیجه پاپ&zwnj;ها و مقامات عالی&zwnj;رتبه گربه&zwnj;ها را محکوم کردند و حیوانات اغلب شکنجه و کشته شدند.</p>\r\n\r\n<p dir=\"RTL\">گربه&zwnj;ها به همراه مهاجران اروپایی وارد آمریکای شمالی و جنوبی شدند. هنگامی که مهاجران شروع به زراعت کردند، گربه&zwnj;ها از طریق توانایی طبیعی خود در شکار، راندن جوندگان و خدمت به&zwnj;عنوان حیوانات خانگی همراه وفادار، به ایجاد پیوند منحصر به فرد انسان و حیوان کمک کردند. امروزه، گربه خانگی با نزدیک به 74 میلیون گربه در خانه&zwnj;ها، محبوب&zwnj;ترین حیوان خانگی در سراسر جهان است.</p>\r\n', '<p dir=\"RTL\">تخمین زده می شود که حدود 720 میلیون گربه خانگی و یا بی سرپرست در سراسر جهان وجود دارد. تصور می&zwnj;شود این گربه&zwnj;سانان بازیگوش برای اولین بار در حدود 7500 سال قبل از میلاد اهلی شده&zwnj;اند و امروزه به یکی از اعضای محبوب خانواده&zwnj;ها در سراسر جهان تبدیل شده&zwnj;اند.</p>\r\n', 2, 1, 'developer', 13, 1000, 'گربه ها,,گربه‌سانان بازیگوش', 'همه چیز در مورد گربه ها', 'همه چیز در مورد گربه ها', 'active', 'cat', NULL, '2026-07-25 09:09:49', '2026-07-29 12:11:05');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

DROP TABLE IF EXISTS `blog_categories`;
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL,
  `slug` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL,
  `sort` int DEFAULT '1000',
  `status` enum('active','pending') CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `title`, `slug`, `sort`, `status`, `created_at`, `updated_at`) VALUES
(1, 'تغذیه و سلامت', 'nutrition-and-health', 1, 'active', '2026-07-22 01:45:25', '2026-07-22 03:54:32'),
(2, 'دانستنی های گربه ', 'cat-facts', 1000, 'active', '2026-07-25 09:03:12', '2026-07-25 09:03:12');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

DROP TABLE IF EXISTS `blog_comments`;
CREATE TABLE IF NOT EXISTS `blog_comments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `blog_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `blog_comments_blog_id_foreign` (`blog_id`),
  KEY `blog_comments_user_id_foreign` (`user_id`),
  KEY `blog_comments_parent_id_foreign` (`parent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_comments`
--

INSERT INTO `blog_comments` (`id`, `blog_id`, `user_id`, `parent_id`, `comment`, `email`, `status`, `created_at`, `updated_at`) VALUES
(5, 3, 1, NULL, ' مطلب جالبی بود لطفا درباره بیماری های گربه هم اگر امکان دارد بیشتر توضیح دهید', 'zohreheslami99@gmail.com', 'active', '2026-07-26 02:32:59', '2026-07-26 02:32:59'),
(6, 3, 1, 5, 'ممنون از نگاه محبت امیز شما بله حتما', NULL, 'active', '2026-07-26 03:58:38', '2026-07-26 03:58:38'),
(7, 2, 1, NULL, 'fdgfddfdf', 'zohreheslami99@gmail.com', 'pending', '2026-08-05 14:57:30', '2026-08-05 14:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
CREATE TABLE IF NOT EXISTS `brands` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `key_word` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_featured` enum('yes','no') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no',
  `link` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('global','iranian') COLLATE utf8mb4_unicode_ci DEFAULT 'global',
  `sort` int DEFAULT '1000',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `title`, `description`, `meta_title`, `key_word`, `meta_description`, `slug`, `is_featured`, `link`, `type`, `sort`, `status`, `created_at`, `updated_at`) VALUES
(3, 'وینستون', '<p>وینستون</p>\r\n', 'winston', 'winston', 'winston', 'winston', 'yes', NULL, 'global', 1, 'active', '2026-07-09 10:14:08', '2026-07-25 03:32:07'),
(4, 'سانی پت', '<h1>سانی پت</h1>\r\n', 'سانی پت', 'سانی پت', 'سانی پت', 'sunny-pet', 'yes', NULL, 'global', 2, 'active', '2026-07-18 09:14:11', '2026-07-25 03:37:07'),
(5, 'نوتری پت(Nutri pet)', '<p>Nutri pet</p>\r\n', NULL, NULL, NULL, 'nutri-pet', 'yes', NULL, 'iranian', 1000, 'active', '2026-07-25 03:30:17', '2026-07-25 03:55:34'),
(6, 'سلبن(Celebone)', '<p>Celebone</p>\r\n', NULL, NULL, NULL, 'celebone', 'yes', NULL, 'iranian', 1000, 'active', '2026-07-25 03:52:23', '2026-07-25 03:52:35'),
(7, 'وودوو(Voodoo)', '<p>وودوو(Voodoo)</p>\r\n', 'وودوو(Voodoo)', 'وودوو(Voodoo)', 'وودوو(Voodoo)', 'وودوو(Voodoo)', 'yes', NULL, 'global', 1000, 'active', '2026-07-28 10:11:38', '2026-07-28 10:11:38');

-- --------------------------------------------------------

--
-- Table structure for table `car_sliders`
--

DROP TABLE IF EXISTS `car_sliders`;
CREATE TABLE IF NOT EXISTS `car_sliders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title1` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `title2` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `text` text COLLATE utf8mb3_persian_ci,
  `link` text COLLATE utf8mb3_persian_ci,
  `sort` int NOT NULL DEFAULT '1',
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `show_in_menu` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'yes',
  `show_in_footer` enum('yes','no') COLLATE utf8mb4_unicode_ci DEFAULT 'no',
  `show_in_page` enum('yes','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'no',
  `sort` int DEFAULT '1000',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `title`, `slug`, `description`, `show_in_menu`, `show_in_footer`, `show_in_page`, `sort`, `status`, `created_at`, `updated_at`) VALUES
(2, NULL, 'لوازم سگ', 'محصولات-سگ', NULL, 'yes', 'no', 'yes', 1, 'active', '2026-07-08 11:21:02', '2026-07-28 04:12:29'),
(3, 2, 'تغذیه سگ', 'غذای-سگ', NULL, 'yes', 'no', NULL, 2, 'active', '2026-07-09 02:43:46', '2026-07-28 04:12:44'),
(4, 3, 'غذای خشک سگ', 'dry-food', NULL, 'yes', 'yes', NULL, 1000, 'active', '2026-07-18 08:45:18', '2026-07-28 04:12:59'),
(5, 3, 'کنسرو و سوپ', 'canned-soup', NULL, 'yes', 'no', NULL, 1000, 'active', '2026-07-18 08:52:48', '2026-07-28 04:13:15'),
(6, NULL, 'لوازم گربه', 'cat', NULL, 'yes', 'no', 'yes', 1000, 'active', '2026-07-21 03:24:57', '2026-07-21 03:24:57'),
(7, NULL, 'پرندگان و جوندگان', 'birds-rodents', NULL, 'yes', 'no', 'yes', 1000, 'active', '2026-07-21 04:15:38', '2026-07-28 04:15:16'),
(8, 6, 'تغذیه گربه', 'cat-nutrition', NULL, 'yes', 'no', NULL, 1000, 'active', '2026-07-21 04:24:53', '2026-07-28 04:13:38'),
(9, 8, 'غذای خشک گربه', 'dry-cat-food', NULL, 'yes', 'no', NULL, 1000, 'active', '2026-07-21 04:31:01', '2026-07-28 04:20:38'),
(10, 8, 'پوچ و کنسرو گربه', 'canned cat food', NULL, 'yes', 'no', NULL, 1000, 'active', '2026-07-21 08:03:04', '2026-07-28 04:14:25'),
(11, 8, 'بستنی و تشویقی گربه', 'icecream-refreshments', NULL, 'yes', 'yes', NULL, 1000, 'active', '2026-07-21 08:03:04', '2026-07-28 04:14:45'),
(15, 7, 'لوازم پرندگان', 'bird-supplies', NULL, 'yes', 'no', 'no', 1000, 'active', '2026-07-23 09:26:41', '2026-07-23 09:26:41'),
(14, 6, 'خاک و دستشویی گربه', 'dirt-toilet', NULL, 'yes', 'no', NULL, 1000, 'active', '2026-07-21 04:47:15', '2026-07-28 04:15:00'),
(16, 15, 'قفس و استند بازی', 'قفس-و-استند-بازی', NULL, 'yes', 'yes', 'no', 1000, 'active', '2026-07-28 04:08:34', '2026-07-28 04:08:34'),
(17, 15, 'دانه و غلات', 'دانه-و-غلات', NULL, 'yes', 'no', 'no', 1000, 'active', '2026-08-06 01:43:15', '2026-08-06 01:43:15');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
CREATE TABLE IF NOT EXISTS `cities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `province_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `cities_province_id_name_unique` (`province_id`,`name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=1354 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `province_id`, `name`) VALUES
(11, 1, 'آبش احمد'),
(18, 1, 'آذرشهر'),
(36, 1, 'آقکند'),
(51, 1, 'اچاچی'),
(59, 1, 'اربطان'),
(89, 1, 'اسکو'),
(134, 1, 'اهر'),
(144, 1, 'ایلخچی'),
(167, 1, 'باسمنج'),
(187, 1, 'بخشایش'),
(205, 1, 'بستان آباد'),
(219, 1, 'بناب'),
(220, 1, 'بناب مرند'),
(307, 1, 'تبریز'),
(312, 1, 'ترک'),
(314, 1, 'ترکمانچای'),
(315, 1, 'تسوج'),
(334, 1, 'تیکمه داش'),
(335, 1, 'تیمورلو'),
(347, 1, 'جلفا'),
(357, 1, 'جوان قلعه'),
(435, 1, 'خاروانا'),
(439, 1, 'خامنه'),
(445, 1, 'خداجو(خراجو)'),
(453, 1, 'خسروشاه'),
(463, 1, 'خمارلو'),
(473, 1, 'خواجه'),
(484, 1, 'خوشه مهر'),
(492, 1, 'داریان'),
(531, 1, 'دوزدوزان'),
(625, 1, 'زرنق'),
(635, 1, 'زنوز'),
(661, 1, 'سراب'),
(677, 1, 'سردرود'),
(731, 1, 'سهند'),
(743, 1, 'سیس'),
(749, 1, 'سیه رود'),
(766, 1, 'شبستر'),
(768, 1, 'شربیان'),
(769, 1, 'شرفخانه'),
(781, 1, 'شندآباد'),
(826, 1, 'صوفیان'),
(840, 1, 'عاشقلو'),
(843, 1, 'عجب شیر'),
(855, 1, 'علیشاه'),
(919, 1, 'قره آغاج'),
(982, 1, 'کشکسرای'),
(992, 1, 'کلوانق'),
(994, 1, 'کلیبر'),
(1012, 1, 'کوزه کنان'),
(1083, 1, 'گوگان'),
(1093, 1, 'لاریجان'),
(1118, 1, 'لیلان'),
(1133, 1, 'مبارک شهر'),
(1153, 1, 'مراغه'),
(1160, 1, 'مرند'),
(1189, 1, 'ملکان'),
(1190, 1, 'ممقان'),
(1210, 1, 'مهربان'),
(1220, 1, 'میانه'),
(1255, 1, 'نظرکهریزی'),
(1312, 1, 'هادیشهر'),
(1320, 1, 'هریس'),
(1325, 1, 'هشترود'),
(1339, 1, 'هوراند'),
(1297, 1, 'وایقان'),
(1303, 1, 'ورزقان'),
(1347, 1, 'یامچی'),
(41, 2, 'آواجیق'),
(75, 2, 'ارومیه'),
(101, 2, 'اشنویه'),
(149, 2, 'ایواوغلی'),
(163, 2, 'باروق'),
(165, 2, 'بازرگان'),
(243, 2, 'بوکان'),
(289, 2, 'پلدشت'),
(293, 2, 'پیرانشهر'),
(301, 2, 'تازه شهر'),
(303, 2, 'تازه کندنصرت آباد'),
(319, 2, 'تکاب'),
(409, 2, 'چهاربرج'),
(415, 2, 'حاجیلار'),
(460, 2, 'خلیفان'),
(486, 2, 'خوی'),
(553, 2, 'دیزج دیز'),
(575, 2, 'ربط'),
(620, 2, 'زرآباد'),
(678, 2, 'سردشت'),
(687, 2, 'سرو'),
(705, 2, 'سلماس'),
(744, 2, 'سیلوانه'),
(746, 2, 'سیمینه'),
(748, 2, 'سیه چشمه'),
(762, 2, 'شاهین دژ'),
(785, 2, 'شوط'),
(897, 2, 'فیرورق'),
(921, 2, 'قره ضیاءالدین'),
(929, 2, 'قطور'),
(944, 2, 'قوشچی'),
(981, 2, 'کشاورز'),
(1082, 2, 'گوگ تپه'),
(1091, 2, 'لاجان'),
(1126, 2, 'ماکو'),
(1145, 2, 'محمدیار'),
(1148, 2, 'محمودآباد'),
(1159, 2, 'مرگنلر'),
(1203, 2, 'مهاباد'),
(1216, 2, 'میاندوآب'),
(1223, 2, 'میرآباد'),
(1233, 2, 'نازک علیا'),
(1236, 2, 'نالوس'),
(1257, 2, 'نقده'),
(1263, 2, 'نلاس'),
(1280, 2, 'نوشین'),
(1352, 2, 'یولاگلدی'),
(14, 3, 'آبی بیگلو'),
(20, 3, 'آراللو'),
(63, 3, 'اردبیل'),
(68, 3, 'اردیموسی'),
(91, 3, 'اسلام اباد'),
(104, 3, 'اصلاندوز'),
(111, 3, 'النی'),
(271, 3, 'بیله سوار'),
(273, 3, 'پارس آباد'),
(302, 3, 'تازه کندانگوت'),
(336, 3, 'ثمرین'),
(343, 3, 'جعفرآباد'),
(459, 3, 'خلخال'),
(587, 3, 'رضی'),
(638, 3, 'زهرا'),
(682, 3, 'سرعین'),
(859, 3, 'عنبران'),
(872, 3, 'فخراباد'),
(924, 3, 'قصابه'),
(993, 3, 'کلور'),
(1010, 3, 'کوراییم'),
(1051, 3, 'گرمی'),
(1090, 3, 'گیوی'),
(1098, 3, 'لاهرود'),
(1152, 3, 'مرادلو'),
(1175, 3, 'مشگین شهر'),
(1183, 3, 'مغان سر'),
(1264, 3, 'نمین'),
(1287, 3, 'نیر'),
(1324, 3, 'هشتجین'),
(1344, 3, 'هیر'),
(21, 4, 'آران وبیدگل'),
(46, 4, 'ابریشم'),
(48, 4, 'ابوزیدآباد'),
(64, 4, 'اردستان'),
(80, 4, 'اژیه'),
(102, 4, 'اصغرآباد'),
(103, 4, 'اصفهان'),
(107, 4, 'افوس'),
(127, 4, 'انارک'),
(145, 4, 'ایمانشهر'),
(160, 4, 'بادرود'),
(169, 4, 'باغ بهادران'),
(172, 4, 'باغشاد'),
(175, 4, 'بافران'),
(195, 4, 'برزک'),
(197, 4, 'برف انبار'),
(250, 4, 'بهاران شهر'),
(251, 4, 'بهارستان'),
(247, 4, 'بویین ومیاندشت'),
(264, 4, 'بیده'),
(294, 4, 'پیربکران'),
(327, 4, 'تودشک'),
(332, 4, 'تیران'),
(353, 4, 'جندق'),
(361, 4, 'جوزدان'),
(363, 4, 'جوشقان قالی'),
(374, 4, 'چادگان'),
(386, 4, 'چرمهین'),
(399, 4, 'چمگردان'),
(416, 4, 'حبیب آباد'),
(420, 4, 'حسن اباد'),
(431, 4, 'حنا'),
(438, 4, 'خالدآباد'),
(467, 4, 'خمینی شهر'),
(475, 4, 'خوانسار'),
(476, 4, 'خور'),
(478, 4, 'خورزوق'),
(490, 4, 'داران'),
(496, 4, 'دامنه'),
(504, 4, 'درچه'),
(515, 4, 'دستگرد'),
(540, 4, 'ده سرخ'),
(542, 4, 'دهاقان'),
(548, 4, 'دهق'),
(537, 4, 'دولت آباد'),
(554, 4, 'دیزیچه'),
(578, 4, 'رزوه'),
(584, 4, 'رضوانشهر'),
(613, 4, 'زازران'),
(619, 4, 'زاینده رود'),
(629, 4, 'زرین شهر'),
(636, 4, 'زواره'),
(642, 4, 'زیار'),
(645, 4, 'زیباشهر'),
(658, 4, 'سجزی'),
(660, 4, 'سده لنجان'),
(696, 4, 'سفیدشهر'),
(709, 4, 'سمیرم'),
(747, 4, 'سین'),
(750, 4, 'شاپورآباد'),
(763, 4, 'شاهین شهر'),
(798, 4, 'شهرضا'),
(831, 4, 'طالخونچه'),
(837, 4, 'طرق رود'),
(845, 4, 'عسگران'),
(851, 4, 'علویجه'),
(870, 4, 'فتح آباد'),
(879, 4, 'فرخی'),
(886, 4, 'فریدونشهر'),
(892, 4, 'فلاورجان'),
(894, 4, 'فولادشهر'),
(940, 4, 'قمصر'),
(947, 4, 'قهجاورستان'),
(948, 4, 'قهدریجان'),
(959, 4, 'کاشان'),
(964, 4, 'کامو و چوگان'),
(976, 4, 'کرکوند'),
(995, 4, 'کلیشادوسودرجان'),
(997, 4, 'کمشچه'),
(998, 4, 'کمه'),
(1026, 4, 'کهریزسنگ'),
(1013, 4, 'کوشک'),
(1017, 4, 'کوهپایه'),
(1045, 4, 'گرگاب'),
(1053, 4, 'گزبرخوار'),
(1060, 4, 'گلپایگان'),
(1061, 4, 'گلدشت'),
(1065, 4, 'گلشن'),
(1066, 4, 'گلشهر'),
(1084, 4, 'گوگد'),
(1100, 4, 'لای بید'),
(1134, 4, 'مبارکه'),
(1135, 4, 'مجلسی'),
(1138, 4, 'محمدآباد'),
(1171, 4, 'مشکات'),
(1195, 4, 'منظریه'),
(1202, 4, 'مهاباد'),
(1228, 4, 'میمه'),
(1237, 4, 'نایین'),
(1238, 4, 'نجف آباد'),
(1248, 4, 'نصرآباد'),
(1252, 4, 'نطنز'),
(1278, 4, 'نوش آباد'),
(1286, 4, 'نیاسر'),
(1290, 4, 'نیک آباد'),
(1319, 4, 'هرند'),
(1304, 4, 'ورزنه'),
(1305, 4, 'ورنامخواست'),
(1306, 4, 'وزوان'),
(1308, 4, 'ونک'),
(26, 5, 'آسارا'),
(98, 5, 'اشتهارد'),
(290, 5, 'پلنگ آباد'),
(322, 5, 'تنکمان'),
(408, 5, 'چهارباغ'),
(795, 5, 'شهرجدیدهشتگرد'),
(832, 5, 'طالقان'),
(972, 5, 'کرج'),
(996, 5, 'کمال شهر'),
(1019, 5, 'کوهسار'),
(1048, 5, 'گرمدره'),
(1063, 5, 'گلسار'),
(1131, 5, 'ماهدشت'),
(1142, 5, 'محمدشهر'),
(1174, 5, 'مشکین دشت'),
(1254, 5, 'نظرآباد'),
(1326, 5, 'هشتگرد'),
(8, 6, 'آبدانان'),
(30, 6, 'آسمان آباد'),
(73, 6, 'ارکواز'),
(143, 6, 'ایلام'),
(147, 6, 'ایوان'),
(188, 6, 'بدره'),
(210, 6, 'بلاوه'),
(292, 6, 'پهله'),
(326, 6, 'توحید'),
(344, 6, 'جعفراباد'),
(387, 6, 'چشمه شیرین'),
(404, 6, 'چوار'),
(510, 6, 'دره شهر'),
(521, 6, 'دلگشا'),
(551, 6, 'دهلران'),
(626, 6, 'زرنه'),
(662, 6, 'سراب باغ'),
(664, 6, 'سرابله'),
(764, 6, 'شباب'),
(811, 6, 'صالح آباد'),
(1113, 6, 'لومار'),
(1122, 6, 'ماژین'),
(1207, 6, 'مهر'),
(1209, 6, 'مهران'),
(1199, 6, 'مورموری'),
(1200, 6, 'موسیان'),
(1229, 6, 'میمه'),
(2, 7, 'آب پخش'),
(3, 7, 'آباد'),
(7, 7, 'آبدان'),
(116, 7, 'امام حسن'),
(126, 7, 'انارستان'),
(135, 7, 'اهرم'),
(161, 7, 'بادوله'),
(189, 7, 'برازجان'),
(190, 7, 'بردخون'),
(191, 7, 'بردستان'),
(228, 7, 'بندردیر'),
(229, 7, 'بندردیلم'),
(230, 7, 'بندرریگ'),
(232, 7, 'بندرکنگان'),
(234, 7, 'بندرگناوه'),
(238, 7, 'بنک'),
(252, 7, 'بهارستان'),
(241, 7, 'بوشکان'),
(242, 7, 'بوشهر'),
(261, 7, 'بیدخون'),
(323, 7, 'تنگ ارم'),
(349, 7, 'جم'),
(381, 7, 'چاه مبارک'),
(388, 7, 'چغادک'),
(434, 7, 'خارک'),
(480, 7, 'خورموج'),
(494, 7, 'دالکی'),
(523, 7, 'دلوار'),
(529, 7, 'دوراهک'),
(606, 7, 'ریز'),
(693, 7, 'سعد آباد'),
(737, 7, 'سیراف'),
(765, 7, 'شبانکاره'),
(780, 7, 'شنبه'),
(841, 7, 'عالی شهر'),
(846, 7, 'عسلویه'),
(962, 7, 'کاکی'),
(991, 7, 'کلمه'),
(1240, 7, 'نخل تقی'),
(1298, 7, 'وحدتیه'),
(10, 8, 'آبسرد'),
(12, 8, 'آبعلی'),
(52, 8, 'احمد آباد مستوفی'),
(60, 8, 'ارجمند'),
(93, 8, 'اسلامشهر'),
(130, 8, 'اندیشه'),
(171, 8, 'باغستان'),
(177, 8, 'باقرشهر'),
(244, 8, 'بومهن'),
(277, 8, 'پاکدشت'),
(281, 8, 'پردیس'),
(282, 8, 'پرند'),
(297, 8, 'پیشوا'),
(308, 8, 'تجریش'),
(330, 8, 'تهران'),
(355, 8, 'جوادآباد'),
(410, 8, 'چهاردانگه'),
(419, 8, 'حسن آباد'),
(525, 8, 'دماوند'),
(574, 8, 'رباطکریم'),
(598, 8, 'رودهن'),
(603, 8, 'ری'),
(758, 8, 'شاهدشهر'),
(771, 8, 'شریف آباد'),
(779, 8, 'شمشک'),
(800, 8, 'شهریار'),
(815, 8, 'صالحیه'),
(817, 8, 'صباشهر'),
(820, 8, 'صفادشت'),
(881, 8, 'فردوسیه'),
(884, 8, 'فرون اباد'),
(891, 8, 'فشم'),
(901, 8, 'فیروزکوه'),
(912, 8, 'قدس'),
(914, 8, 'قرچک'),
(936, 8, 'قلعه نو'),
(950, 8, 'قیام دشت'),
(1027, 8, 'کهریزک'),
(1037, 8, 'کیلان'),
(1064, 8, 'گلستان'),
(1109, 8, 'لواسان'),
(1186, 8, 'ملارد'),
(1245, 8, 'نسیم شهر'),
(1251, 8, 'نصیرشهر'),
(1299, 8, 'وحیدیه'),
(1300, 8, 'ورامین'),
(38, 9, 'آلونی'),
(67, 9, 'اردل'),
(152, 9, 'باباحیدر'),
(166, 9, 'بازفت'),
(200, 9, 'بروجن'),
(212, 9, 'بلداجی'),
(218, 9, 'بن'),
(280, 9, 'پردنجان'),
(366, 9, 'جونقان'),
(393, 9, 'چلگرد'),
(394, 9, 'چلیچه'),
(516, 9, 'دستنا'),
(517, 9, 'دشتک'),
(652, 9, 'سامان'),
(674, 9, 'سرخون'),
(679, 9, 'سردشت'),
(694, 9, 'سفیددشت'),
(719, 9, 'سودجان'),
(721, 9, 'سورشجان'),
(777, 9, 'شلمزار'),
(799, 9, 'شهرکرد'),
(825, 9, 'صمصامی'),
(830, 9, 'طاقانک'),
(862, 9, 'فارسان'),
(874, 9, 'فرادبنه'),
(878, 9, 'فرخ شهر'),
(904, 9, 'فیل اباد'),
(953, 9, 'کاج'),
(1034, 9, 'کیان'),
(1077, 9, 'گندمان'),
(1086, 9, 'گهرو'),
(1078, 9, 'گوجان'),
(1102, 9, 'لردگان'),
(1127, 9, 'مال خلیفه'),
(1192, 9, 'منج'),
(1234, 9, 'ناغان'),
(1235, 9, 'نافچ'),
(1258, 9, 'نقنه'),
(1313, 9, 'هارونی'),
(1329, 9, 'هفشجان'),
(1340, 9, 'هوره'),
(1302, 9, 'وردنجان'),
(1348, 9, 'یان چشمه'),
(15, 10, 'آبیز'),
(23, 10, 'آرین شهر'),
(44, 10, 'آیسک'),
(70, 10, 'ارسک'),
(85, 10, 'اسدیه'),
(86, 10, 'اسفدن'),
(94, 10, 'اسلامیه'),
(208, 10, 'بشرویه'),
(266, 10, 'بیرجند'),
(412, 10, 'حاجی آباد'),
(458, 10, 'خضری دشت بیاض'),
(482, 10, 'خوسف'),
(505, 10, 'درح'),
(558, 10, 'دیهوک'),
(637, 10, 'زهان'),
(666, 10, 'سرایان'),
(668, 10, 'سربیشه'),
(729, 10, 'سه قلعه'),
(782, 10, 'شوسف'),
(833, 10, 'طبس'),
(834, 10, 'طبس مسینا'),
(847, 10, 'عشق آباد'),
(880, 10, 'فردوس'),
(911, 10, 'قاین'),
(949, 10, 'قهستان'),
(1055, 10, 'گزیک'),
(1143, 10, 'محمدشهر'),
(1198, 10, 'مود'),
(1284, 10, 'نهبندان'),
(1294, 10, 'نیمبلوک'),
(54, 11, 'احمدابادصولت'),
(124, 11, 'انابد'),
(158, 11, 'باجگیران'),
(159, 11, 'باخرز'),
(162, 11, 'بار'),
(182, 11, 'بایک'),
(184, 11, 'بجستان'),
(192, 11, 'بردسکن'),
(260, 11, 'بیدخت'),
(306, 11, 'تایباد'),
(310, 11, 'تربت جام'),
(311, 11, 'تربت حیدریه'),
(346, 11, 'جغتای'),
(354, 11, 'جنگل'),
(373, 11, 'چاپشلو'),
(384, 11, 'چخماق'),
(391, 11, 'چکنه'),
(401, 11, 'چناران'),
(425, 11, 'حکم اباد'),
(452, 11, 'خرو'),
(461, 11, 'خلیل آباد'),
(474, 11, 'خواف'),
(499, 11, 'داورزن'),
(507, 11, 'درگز'),
(509, 11, 'درود'),
(538, 11, 'دولت آباد'),
(573, 11, 'رباط سنگ'),
(583, 11, 'رشتخوار'),
(586, 11, 'رضویه'),
(593, 11, 'روداب'),
(609, 11, 'ریواده'),
(610, 11, 'ریوش'),
(655, 11, 'سبزوار'),
(672, 11, 'سرخس'),
(695, 11, 'سفیدسنگ'),
(699, 11, 'سلامی'),
(700, 11, 'سلطان آباد'),
(710, 11, 'سمیع آباد'),
(715, 11, 'سنگان'),
(752, 11, 'شادمهر'),
(755, 11, 'شاندیز'),
(773, 11, 'ششتمد'),
(792, 11, 'شهراباد'),
(796, 11, 'شهرزو'),
(812, 11, 'صالح آباد'),
(838, 11, 'طرقبه'),
(848, 11, 'عشق آباد'),
(885, 11, 'فرهادگرد'),
(889, 11, 'فریمان'),
(902, 11, 'فیروزه'),
(903, 11, 'فیض آباد'),
(907, 11, 'قاسم آباد'),
(913, 11, 'قدمگاه'),
(937, 11, 'قلعه نوعلیا'),
(938, 11, 'قلندرآباد'),
(942, 11, 'قوچان'),
(954, 11, 'کاخک'),
(957, 11, 'کاریز'),
(960, 11, 'کاشمر'),
(971, 11, 'کدکن'),
(984, 11, 'کلات'),
(1002, 11, 'کندر'),
(1059, 11, 'گلبهار'),
(1068, 11, 'گلمکان'),
(1074, 11, 'گناباد'),
(1104, 11, 'لطف آباد'),
(1166, 11, 'مزدآوند'),
(1172, 11, 'مشکان'),
(1176, 11, 'مشهد'),
(1177, 11, 'مشهد ثامن'),
(1178, 11, 'مشهدریزه'),
(1188, 11, 'ملک آباد'),
(1247, 11, 'نشتیفان'),
(1249, 11, 'نصرآباد'),
(1256, 11, 'نقاب'),
(1268, 11, 'نوخندان'),
(1289, 11, 'نیشابور'),
(1293, 11, 'نیل شهر'),
(1333, 11, 'همت آباد'),
(1353, 11, 'یونسی'),
(33, 12, 'آشخانه'),
(40, 12, 'آوا'),
(87, 12, 'اسفراین'),
(150, 12, 'ایور'),
(185, 12, 'بجنورد'),
(296, 12, 'پیش قلعه'),
(331, 12, 'تیتکانلو'),
(337, 12, 'جاجرم'),
(402, 12, 'چناران شهر'),
(424, 12, 'حصارگرمخان'),
(506, 12, 'درق'),
(560, 12, 'راز'),
(643, 12, 'زیارت'),
(712, 12, 'سنخواست'),
(786, 12, 'شوقان'),
(806, 12, 'شیروان'),
(823, 12, 'صفی آباد'),
(861, 12, 'غلامان'),
(864, 12, 'فاروج'),
(908, 12, 'قاضی'),
(945, 12, 'قوشخانه'),
(1050, 12, 'گرمه'),
(1110, 12, 'لوجلی'),
(1351, 12, 'یکه سعود'),
(4, 13, 'آبادان'),
(9, 13, 'آبژدان'),
(25, 13, 'آزادی'),
(34, 13, 'آغاجاری'),
(47, 13, 'ابوحمیظه'),
(76, 13, 'اروندکنار'),
(114, 13, 'الهایی'),
(112, 13, 'الوان'),
(120, 13, 'امیدیه'),
(131, 13, 'اندیمشک'),
(137, 13, 'اهواز'),
(139, 13, 'ایذه'),
(170, 13, 'باغ ملک'),
(204, 13, 'بستان'),
(224, 13, 'بندرامام خمینی'),
(236, 13, 'بندرماهشهر'),
(253, 13, 'بهبهان'),
(262, 13, 'بیدروبه'),
(313, 13, 'ترکالکی'),
(316, 13, 'تشان'),
(340, 13, 'جایزان'),
(352, 13, 'جنت مکان'),
(365, 13, 'جولکی'),
(389, 13, 'چغامیش'),
(396, 13, 'چم گلک'),
(397, 13, 'چمران'),
(407, 13, 'چویبده'),
(417, 13, 'حر'),
(423, 13, 'حسینیه'),
(427, 13, 'حمزه'),
(429, 13, 'حمیدیه'),
(451, 13, 'خرمشهر'),
(468, 13, 'خنافره'),
(491, 13, 'دارخوین'),
(512, 13, 'دزفول'),
(545, 13, 'دهدز'),
(566, 13, 'رامشیر'),
(567, 13, 'رامهرمز'),
(589, 13, 'رفیع'),
(592, 13, 'رود زرد ماشین'),
(615, 13, 'زاووت'),
(639, 13, 'زهره'),
(651, 13, 'سالند'),
(676, 13, 'سرداران'),
(680, 13, 'سردشت'),
(701, 13, 'سلطان آباد'),
(707, 13, 'سماله'),
(726, 13, 'سوسنگرد'),
(733, 13, 'سیاه منصور'),
(751, 13, 'شادگان'),
(756, 13, 'شاوور'),
(767, 13, 'شرافت'),
(778, 13, 'شمس آباد'),
(791, 13, 'شهر امام'),
(802, 13, 'شهیون'),
(783, 13, 'شوش'),
(784, 13, 'شوشتر'),
(803, 13, 'شیبان'),
(814, 13, 'صالح شهر'),
(824, 13, 'صفی آباد'),
(828, 13, 'صیدون'),
(844, 13, 'عرب حسن'),
(857, 13, 'عنبر'),
(871, 13, 'فتح المبین'),
(931, 13, 'قلعه تل'),
(932, 13, 'قلعه خواجه'),
(1007, 13, 'کوت سیدنعیم'),
(1008, 13, 'کوت عبداله'),
(1040, 13, 'گتوند'),
(1067, 13, 'گلگیر'),
(1081, 13, 'گوریه'),
(1096, 13, 'لالی'),
(1169, 13, 'مسجدسلیمان'),
(1170, 13, 'مشراگه'),
(1184, 13, 'مقاومت'),
(1185, 13, 'ملاثانی'),
(1191, 13, 'منتظران'),
(1194, 13, 'منصوریه'),
(1217, 13, 'میانرود'),
(1219, 13, 'میانکوه'),
(1222, 13, 'میداود'),
(1232, 13, 'مینوشهر'),
(1328, 13, 'هفتگل'),
(1336, 13, 'هندیجان'),
(1341, 13, 'هویزه'),
(1309, 13, 'ویس'),
(1, 14, 'آب بر'),
(50, 14, 'ابهر'),
(74, 14, 'ارمغانخانه'),
(406, 14, 'چورزق'),
(426, 14, 'حلب'),
(449, 14, 'خرمدره'),
(527, 14, 'دندی'),
(627, 14, 'زرین آباد'),
(628, 14, 'زرین رود'),
(631, 14, 'زنجان'),
(657, 14, 'سجاس'),
(703, 14, 'سلطانیه'),
(730, 14, 'سهرورد'),
(816, 14, 'صایین قلعه'),
(951, 14, 'قیدار'),
(974, 14, 'کرسف'),
(1047, 14, 'گرماب'),
(1129, 14, 'ماه نشان'),
(1276, 14, 'نوربهار'),
(1291, 14, 'نیک پی'),
(1342, 14, 'هیدج'),
(19, 15, 'آرادان'),
(122, 15, 'امیریه'),
(148, 15, 'ایوانکی'),
(207, 15, 'بسطام'),
(258, 15, 'بیارجمند'),
(495, 15, 'دامغان'),
(503, 15, 'درجزین'),
(552, 15, 'دیباج'),
(599, 15, 'رودیان'),
(675, 15, 'سرخه'),
(708, 15, 'سمنان'),
(760, 15, 'شاهرود'),
(801, 15, 'شهمیرزاد'),
(985, 15, 'کلاته'),
(986, 15, 'کلاته خیج'),
(1029, 15, 'کهن آباد'),
(1049, 15, 'گرمسار'),
(1136, 15, 'مجن'),
(1206, 15, 'مهدی شهر'),
(1214, 15, 'میامی'),
(31, 16, 'آشار'),
(57, 16, 'ادیمی'),
(82, 16, 'اسپکه'),
(95, 16, 'اسماعیل آباد'),
(140, 16, 'ایرانشهر'),
(202, 16, 'بزمان'),
(217, 16, 'بمپور'),
(222, 16, 'بنت'),
(223, 16, 'بنجار'),
(275, 16, 'پارود'),
(287, 16, 'پلان'),
(298, 16, 'پیشین'),
(338, 16, 'جالق'),
(342, 16, 'جزینک'),
(379, 16, 'چاه بهار'),
(392, 16, 'چگرد'),
(436, 16, 'خاش'),
(539, 16, 'ده رییس'),
(535, 16, 'دوست محمد'),
(563, 16, 'راسک'),
(607, 16, 'ریگ ملک'),
(611, 16, 'زابل'),
(617, 16, 'زاهدان'),
(621, 16, 'زرآباد'),
(640, 16, 'زهک'),
(648, 16, 'ساربوک'),
(665, 16, 'سراوان'),
(667, 16, 'سرباز'),
(670, 16, 'سرجنگل'),
(720, 16, 'سوران'),
(740, 16, 'سیرکان'),
(854, 16, 'علی اکبر'),
(893, 16, 'فنوج'),
(916, 16, 'قرقری'),
(926, 16, 'قصرقند'),
(1001, 16, 'کنارک'),
(1041, 16, 'گتیج'),
(1056, 16, 'گشت'),
(1069, 16, 'گلمورتی'),
(1139, 16, 'محمدآباد'),
(1141, 16, 'محمدان'),
(1144, 16, 'محمدی'),
(1212, 16, 'مهرستان'),
(1225, 16, 'میرجاوه'),
(1250, 16, 'نصرت آباد'),
(1261, 16, 'نگور'),
(1281, 16, 'نوک آباد'),
(1292, 16, 'نیک شهر'),
(1343, 16, 'هیدوچ'),
(5, 17, 'آباده'),
(6, 17, 'آباده طشک'),
(61, 17, 'ارد'),
(65, 17, 'اردکان'),
(71, 17, 'ارسنجان'),
(83, 17, 'استهبان'),
(96, 17, 'اسیر'),
(100, 17, 'اشکنان'),
(106, 17, 'افزر'),
(109, 17, 'اقلید'),
(117, 17, 'امام شهر'),
(136, 17, 'اهل'),
(133, 17, 'اوز'),
(138, 17, 'ایج'),
(141, 17, 'ایزدخواست'),
(151, 17, 'باب انار'),
(154, 17, 'بابامنیر'),
(178, 17, 'بالاده'),
(221, 17, 'بنارویه'),
(256, 17, 'بهمن'),
(239, 17, 'بوانات'),
(267, 17, 'بیرم'),
(269, 17, 'بیضا'),
(351, 17, 'جنت شهر'),
(369, 17, 'جهرم'),
(368, 17, 'جویم'),
(382, 17, 'چاه ورز'),
(413, 17, 'حاجی آباد'),
(418, 17, 'حسامی'),
(421, 17, 'حسن اباد'),
(442, 17, 'خانه زنیان'),
(443, 17, 'خانیمن'),
(444, 17, 'خاوران'),
(446, 17, 'خرامه'),
(454, 17, 'خشت'),
(469, 17, 'خنج'),
(477, 17, 'خور'),
(481, 17, 'خوزی'),
(485, 17, 'خومه زار'),
(487, 17, 'خیراباد'),
(489, 17, 'داراب'),
(493, 17, 'داریان'),
(500, 17, 'دبیران'),
(513, 17, 'دژکرد'),
(547, 17, 'دهرم'),
(549, 17, 'دهکویه'),
(528, 17, 'دوبرجی'),
(532, 17, 'دوزه'),
(564, 17, 'رامجرد'),
(579, 17, 'رستاق'),
(600, 17, 'رونیز'),
(618, 17, 'زاهدشهر'),
(622, 17, 'زرقان'),
(634, 17, 'زنگی اباد'),
(659, 17, 'سده'),
(689, 17, 'سروستان'),
(692, 17, 'سعادت شهر'),
(702, 17, 'سلطان شهر'),
(723, 17, 'سورمق'),
(736, 17, 'سیدان'),
(774, 17, 'ششده'),
(794, 17, 'شهرپیر'),
(797, 17, 'شهرصدرا'),
(804, 17, 'شیراز'),
(819, 17, 'صغاد'),
(821, 17, 'صفاشهر'),
(839, 17, 'طسوج'),
(850, 17, 'علامرودشت'),
(856, 17, 'عماد شهر'),
(865, 17, 'فاروق'),
(868, 17, 'فال'),
(873, 17, 'فدامی'),
(875, 17, 'فراشبند'),
(890, 17, 'فسا'),
(898, 17, 'فیروزآباد'),
(906, 17, 'قادراباد'),
(910, 17, 'قایمیه'),
(920, 17, 'قره بلاغ'),
(927, 17, 'قطب آباد'),
(928, 17, 'قطرویه'),
(952, 17, 'قیر'),
(956, 17, 'کارزین (فتح آباد)'),
(958, 17, 'کازرون'),
(963, 17, 'کامفیروز'),
(980, 17, 'کره ای'),
(1000, 17, 'کنارتخته'),
(1005, 17, 'کوار'),
(1006, 17, 'کوپن'),
(1022, 17, 'کوهنجان'),
(1044, 17, 'گراش'),
(1071, 17, 'گله دار'),
(1092, 17, 'لار'),
(1097, 17, 'لامرد'),
(1101, 17, 'لپویی'),
(1105, 17, 'لطیفی'),
(1119, 17, 'مادرسلیمان'),
(1132, 17, 'مبارک آباددیز'),
(1147, 17, 'محمله'),
(1161, 17, 'مرودشت'),
(1165, 17, 'مزایجان'),
(1173, 17, 'مشکان'),
(1179, 17, 'مصیری'),
(1180, 17, 'معزابادجابری'),
(1208, 17, 'مهر'),
(1218, 17, 'میانشهر'),
(1227, 17, 'میمند'),
(1266, 17, 'نوبندگان'),
(1267, 17, 'نوجین'),
(1269, 17, 'نودان'),
(1274, 17, 'نورآباد'),
(1285, 17, 'نی ریز'),
(1331, 17, 'هماشهر'),
(1301, 17, 'وراوی'),
(13, 18, 'آبگرم'),
(16, 18, 'آبیک'),
(42, 18, 'آوج'),
(62, 18, 'ارداق'),
(88, 18, 'اسفرورین'),
(108, 18, 'اقبالیه'),
(113, 18, 'الوند'),
(245, 18, 'بویین زهرا'),
(263, 18, 'بیدستان'),
(305, 18, 'تاکستان'),
(437, 18, 'خاکعلی'),
(450, 18, 'خرمدشت'),
(497, 18, 'دانسفهان'),
(562, 18, 'رازمیان'),
(698, 18, 'سگزآباد'),
(739, 18, 'سیردان'),
(754, 18, 'شال'),
(772, 18, 'شریفیه'),
(829, 18, 'ضیاآباد'),
(922, 18, 'قزوین'),
(1025, 18, 'کوهین'),
(1146, 18, 'محمدیه'),
(1150, 18, 'محمودآبادنمونه'),
(1181, 18, 'معلم کلایه'),
(1243, 18, 'نرجه'),
(345, 19, 'جعفریه'),
(514, 19, 'دستجرد'),
(704, 19, 'سلفچگان'),
(939, 19, 'قم'),
(941, 19, 'قنوات'),
(1028, 19, 'کهک'),
(22, 20, 'آرمرده'),
(132, 20, 'اورامان تخت'),
(153, 20, 'بابارشانی'),
(181, 20, 'بانه'),
(194, 20, 'برده رشه'),
(211, 20, 'بلبان آباد'),
(246, 20, 'بویین سفلی'),
(259, 20, 'بیجار'),
(295, 20, 'پیرتاج'),
(324, 20, 'توپ آغاج'),
(403, 20, 'چناره'),
(422, 20, 'حسین آباد'),
(511, 20, 'دزج'),
(520, 20, 'دلبران'),
(550, 20, 'دهگلان'),
(557, 20, 'دیواندره'),
(630, 20, 'زرینه'),
(688, 20, 'سروآباد'),
(690, 20, 'سریش آباد'),
(697, 20, 'سقز'),
(711, 20, 'سنته'),
(718, 20, 'سنندج'),
(788, 20, 'شویشه'),
(809, 20, 'صاحب'),
(917, 20, 'قروه'),
(965, 20, 'کامیاران'),
(966, 20, 'کانی دینار'),
(967, 20, 'کانی سور'),
(1164, 20, 'مریوان'),
(1197, 20, 'موچش'),
(1321, 20, 'هزارکانیان'),
(1346, 20, 'یاسوکند'),
(56, 21, 'اختیارآباد'),
(69, 21, 'ارزوییه'),
(123, 21, 'امین شهر'),
(125, 21, 'انار'),
(129, 21, 'اندوهجرد'),
(173, 21, 'باغین'),
(174, 21, 'بافت'),
(193, 21, 'بردسیر'),
(198, 21, 'بروات'),
(203, 21, 'بزنجان'),
(214, 21, 'بلورد'),
(215, 21, 'بلوک'),
(216, 21, 'بم'),
(254, 21, 'بهرمان'),
(276, 21, 'پاریز'),
(341, 21, 'جبالبارز'),
(356, 21, 'جوادیه الهیه'),
(359, 21, 'جوپار'),
(362, 21, 'جوزم'),
(370, 21, 'جیرفت'),
(380, 21, 'چاه دادخدا'),
(383, 21, 'چترود'),
(433, 21, 'خاتون اباد'),
(441, 21, 'خانوک'),
(472, 21, 'خواجو شهر'),
(479, 21, 'خورسند'),
(501, 21, 'درب بهشت'),
(518, 21, 'دشتکار'),
(541, 21, 'ده کهان'),
(544, 21, 'دهج'),
(534, 21, 'دوساری'),
(559, 21, 'رابر'),
(570, 21, 'راور'),
(571, 21, 'راین'),
(588, 21, 'رفسنجان'),
(590, 21, 'رمشک'),
(594, 21, 'رودبار'),
(605, 21, 'ریحان'),
(624, 21, 'زرند'),
(633, 21, 'زنگی آباد'),
(641, 21, 'زهکلوت'),
(646, 21, 'زیدآباد'),
(738, 21, 'سیرجان'),
(741, 21, 'سیریز'),
(790, 21, 'شهداد'),
(793, 21, 'شهربابک'),
(822, 21, 'صفاییه'),
(852, 21, 'علی اباد'),
(858, 21, 'عنبرآباد'),
(866, 21, 'فاریاب'),
(896, 21, 'فهرج'),
(935, 21, 'قلعه گنج'),
(961, 21, 'کاظم آباد'),
(977, 21, 'کرمان'),
(983, 21, 'کشکوییه'),
(1030, 21, 'کهنوج'),
(1016, 21, 'کوهبنان'),
(1035, 21, 'کیانشهر'),
(1058, 21, 'گلباف'),
(1062, 21, 'گلزار'),
(1076, 21, 'گنبکی'),
(1095, 21, 'لاله زار'),
(1130, 21, 'ماهان'),
(1140, 21, 'محمدآباد'),
(1151, 21, 'محی آباد'),
(1156, 21, 'مردهک'),
(1168, 21, 'مس سرچشمه'),
(1196, 21, 'منوجان'),
(1239, 21, 'نجف شهر'),
(1244, 21, 'نرماشیر'),
(1253, 21, 'نظام شهر'),
(1260, 21, 'نگار'),
(1270, 21, 'نودژ'),
(1314, 21, 'هجدک'),
(1332, 21, 'هماشهر'),
(1337, 21, 'هنزا'),
(1350, 21, 'یزدان شهر'),
(77, 22, 'ازگله'),
(90, 22, 'اسلام آبادغرب'),
(180, 22, 'بانوره'),
(183, 22, 'باینگان'),
(268, 22, 'بیستون'),
(278, 22, 'پاوه'),
(300, 22, 'تازه آباد'),
(358, 22, 'جوانرود'),
(430, 22, 'حمیل'),
(572, 22, 'رباط'),
(591, 22, 'روانسر'),
(604, 22, 'ریجاب'),
(669, 22, 'سرپل ذهاب'),
(686, 22, 'سرمست'),
(691, 22, 'سطر'),
(714, 22, 'سنقر'),
(728, 22, 'سومار'),
(761, 22, 'شاهو'),
(770, 22, 'شروینه'),
(818, 22, 'صحنه'),
(925, 22, 'قصرشیرین'),
(930, 22, 'قلعه'),
(978, 22, 'کرمانشاه'),
(979, 22, 'کرند'),
(1004, 22, 'کنگاور'),
(1011, 22, 'کوزران'),
(1087, 22, 'گهواره'),
(1079, 22, 'گودین'),
(1089, 22, 'گیلانغرب'),
(1215, 22, 'میان راهان'),
(1224, 22, 'میرآباد'),
(1271, 22, 'نودشه'),
(1277, 22, 'نوسود'),
(1317, 22, 'هرسین'),
(1330, 22, 'هلشی'),
(168, 23, 'باشت'),
(240, 23, 'بوستان'),
(272, 23, 'پاتاوه'),
(385, 23, 'چرام'),
(411, 23, 'چیتاب'),
(546, 23, 'دهدشت'),
(536, 23, 'دوگنبدان'),
(555, 23, 'دیشموک'),
(683, 23, 'سرفاریاب'),
(727, 23, 'سوق'),
(732, 23, 'سی سخت'),
(933, 23, 'قلعه رییسی'),
(1043, 23, 'گراب سفلی'),
(1107, 23, 'لنده'),
(1117, 23, 'لیکک'),
(1120, 23, 'مادوان'),
(1121, 23, 'مارگون'),
(1345, 23, 'یاسوج'),
(24, 24, 'آزادشهر'),
(35, 24, 'آق قلا'),
(128, 24, 'انبارآلوم'),
(146, 24, 'اینچه برون'),
(226, 24, 'بندرترکمن'),
(233, 24, 'بندرگز'),
(299, 24, 'تاتارعلیا'),
(348, 24, 'جلین'),
(440, 24, 'خان ببین'),
(522, 24, 'دلند'),
(533, 24, 'دوزین'),
(568, 24, 'رامیان'),
(673, 24, 'سرخنکلاته'),
(716, 24, 'سنگدوین'),
(735, 24, 'سیجوال'),
(745, 24, 'سیمین شهر'),
(810, 24, 'صادق اباد'),
(853, 24, 'علی اباد'),
(867, 24, 'فاضل آباد'),
(876, 24, 'فراغی'),
(915, 24, 'قرق'),
(973, 24, 'کردکوی'),
(990, 24, 'کلاله'),
(1038, 24, 'گالیکش'),
(1046, 24, 'گرگان'),
(1072, 24, 'گلیداغ'),
(1073, 24, 'گمیش تپه'),
(1075, 24, 'گنبدکاووس'),
(1154, 24, 'مراوه'),
(1167, 24, 'مزرعه'),
(1231, 24, 'مینودشت'),
(1262, 24, 'نگین شهر'),
(1272, 24, 'نوده خاندوز'),
(1282, 24, 'نوکنده'),
(27, 25, 'آستارا'),
(29, 25, 'آستانه اشرفیه'),
(55, 25, 'احمدسرگوراب'),
(81, 25, 'اسالم'),
(105, 25, 'اطاقور'),
(119, 25, 'املش'),
(164, 25, 'بازار جمعه'),
(201, 25, 'بره سر'),
(225, 25, 'بندرانزلی'),
(284, 25, 'پره سر'),
(325, 25, 'توتکابن'),
(371, 25, 'جیرنده'),
(372, 25, 'چابکسر'),
(376, 25, 'چاف و چمخاله'),
(405, 25, 'چوبر'),
(432, 25, 'حویق'),
(455, 25, 'خشکبیجار'),
(464, 25, 'خمام'),
(556, 25, 'دیلمان'),
(569, 25, 'رانکوه'),
(576, 25, 'رحیم آباد'),
(580, 25, 'رستم آباد'),
(582, 25, 'رشت'),
(585, 25, 'رضوانشهر'),
(595, 25, 'رودبار'),
(596, 25, 'رودبنه'),
(597, 25, 'رودسر'),
(717, 25, 'سنگر'),
(734, 25, 'سیاهکل'),
(775, 25, 'شفت'),
(776, 25, 'شلمان'),
(827, 25, 'صومعه سرا'),
(895, 25, 'فومن'),
(987, 25, 'کلاچای'),
(1009, 25, 'کوچصفهان'),
(1015, 25, 'کومله'),
(1032, 25, 'کیاشهر'),
(1080, 25, 'گوراب زرمیخ'),
(1099, 25, 'لاهیجان'),
(1103, 25, 'لشت نشاء'),
(1108, 25, 'لنگرود'),
(1111, 25, 'لوشان'),
(1112, 25, 'لولمان'),
(1114, 25, 'لوندویل'),
(1116, 25, 'لیسار'),
(1123, 25, 'ماسال'),
(1124, 25, 'ماسوله'),
(1125, 25, 'ماکلوان'),
(1155, 25, 'مرجقل'),
(1193, 25, 'منجیل'),
(1323, 25, 'هشتپر (تالش)'),
(1296, 25, 'واجارگاه'),
(78, 26, 'ازنا'),
(97, 26, 'اشترینان'),
(110, 26, 'الشتر'),
(115, 26, 'الیگودرز'),
(199, 26, 'بروجرد'),
(265, 26, 'بیران شهر'),
(288, 26, 'پلدختر'),
(377, 26, 'چالانچولان'),
(390, 26, 'چقابل'),
(395, 26, 'چم پلک'),
(400, 26, 'چمن سلطان'),
(447, 26, 'خرم آباد'),
(502, 26, 'درب گنبد'),
(530, 26, 'دورود'),
(614, 26, 'زاغه'),
(656, 26, 'سپیددشت'),
(663, 26, 'سراب دوره'),
(724, 26, 'سوری'),
(757, 26, 'شاهپوراباد'),
(787, 26, 'شول آباد'),
(899, 26, 'فیروزآباد'),
(1018, 26, 'کوهدشت'),
(1021, 26, 'کوهنانی'),
(1042, 26, 'گراب'),
(1182, 26, 'معمولان'),
(1201, 26, 'مومن آباد'),
(1275, 26, 'نورآباد'),
(1327, 26, 'هفت چشمه'),
(1307, 26, 'ونایی'),
(1310, 26, 'ویسیان'),
(37, 27, 'آلاشت'),
(39, 27, 'آمل'),
(72, 27, 'ارطه'),
(118, 27, 'امامزاده عبدالله'),
(121, 27, 'امیرکلا'),
(142, 27, 'ایزدشهر'),
(155, 27, 'بابکان'),
(156, 27, 'بابل'),
(157, 27, 'بابلسر'),
(213, 27, 'بلده'),
(255, 27, 'بهشهر'),
(257, 27, 'بهنمیر'),
(279, 27, 'پایین هولار'),
(286, 27, 'پل سفید'),
(291, 27, 'پول'),
(321, 27, 'تنکابن'),
(367, 27, 'جویبار'),
(378, 27, 'چالوس'),
(398, 27, 'چمستان'),
(448, 27, 'خرم آباد'),
(462, 27, 'خلیل شهر'),
(483, 27, 'خوش رودپی'),
(488, 27, 'دابودشت'),
(565, 27, 'رامسر'),
(581, 27, 'رستمکلا'),
(601, 27, 'رویان'),
(608, 27, 'رینه'),
(623, 27, 'زرگرمحله'),
(647, 27, 'زیرآب'),
(650, 27, 'ساری'),
(671, 27, 'سرخرود'),
(706, 27, 'سلمان شهر'),
(722, 27, 'سورک'),
(805, 27, 'شیرگاه'),
(807, 27, 'شیرود'),
(835, 27, 'طبقده'),
(842, 27, 'عباس اباد'),
(877, 27, 'فرح آباد'),
(887, 27, 'فریدونکنار'),
(888, 27, 'فریم'),
(909, 27, 'قایم شهر'),
(969, 27, 'کتالم وسادات شهر'),
(970, 27, 'کجور'),
(988, 27, 'کلارآباد'),
(989, 27, 'کلاردشت'),
(1023, 27, 'کوهی خیل'),
(1031, 27, 'کیاسر'),
(1033, 27, 'کیاکلا'),
(1039, 27, 'گتاب'),
(1054, 27, 'گزنک'),
(1070, 27, 'گلوگاه'),
(1149, 27, 'محمودآباد'),
(1157, 27, 'مرزن آباد'),
(1158, 27, 'مرزیکلا'),
(1246, 27, 'نشتارود'),
(1259, 27, 'نکا'),
(1273, 27, 'نور'),
(1279, 27, 'نوشهر'),
(1311, 27, 'هادی شهر'),
(1315, 27, 'هچیرود'),
(28, 28, 'آستانه'),
(32, 28, 'آشتیان'),
(43, 28, 'آوه'),
(58, 28, 'اراک'),
(283, 28, 'پرندک'),
(318, 28, 'تفرش'),
(320, 28, 'تلخاب'),
(328, 28, 'توره'),
(339, 28, 'جاورسیان'),
(456, 28, 'خشکرود'),
(466, 28, 'خمین'),
(470, 28, 'خنجین'),
(471, 28, 'خنداب'),
(498, 28, 'داودآباد'),
(524, 28, 'دلیجان'),
(561, 28, 'رازقان'),
(616, 28, 'زاویه'),
(649, 28, 'ساروق'),
(654, 28, 'ساوه'),
(753, 28, 'شازند'),
(789, 28, 'شهباز'),
(860, 28, 'غرق آباد'),
(883, 28, 'فرمهین'),
(943, 28, 'قورچی باشی'),
(955, 28, 'کارچان'),
(999, 28, 'کمیجان'),
(1128, 28, 'مامونیه'),
(1137, 28, 'محلات'),
(1204, 28, 'مهاجران'),
(1226, 28, 'میلاجرد'),
(1242, 28, 'نراق'),
(1265, 28, 'نوبران'),
(1295, 28, 'نیمور'),
(1335, 28, 'هندودر'),
(49, 29, 'ابوموسی'),
(179, 29, 'بالاشهر'),
(206, 29, 'بستک'),
(227, 29, 'بندرجاسک'),
(231, 29, 'بندرعباس'),
(235, 29, 'بندرلنگه'),
(237, 29, 'بندزرک'),
(270, 29, 'بیکاء'),
(274, 29, 'پارسیان'),
(285, 29, 'پل'),
(304, 29, 'تازیان پایین'),
(309, 29, 'تخت'),
(333, 29, 'تیرور'),
(350, 29, 'جناح'),
(375, 29, 'چارک'),
(414, 29, 'حاجی اباد'),
(465, 29, 'خمیر'),
(508, 29, 'درگهان'),
(519, 29, 'دشتی'),
(543, 29, 'دهبارز'),
(602, 29, 'رویدر'),
(644, 29, 'زیارتعلی'),
(681, 29, 'سردشت'),
(685, 29, 'سرگز'),
(713, 29, 'سندرک'),
(725, 29, 'سوزا'),
(742, 29, 'سیریک'),
(836, 29, 'طبل'),
(863, 29, 'فارغان'),
(905, 29, 'فین'),
(923, 29, 'قشم'),
(934, 29, 'قلعه قاضی'),
(1003, 29, 'کنگ'),
(1014, 29, 'کوشکنار'),
(1020, 29, 'کوهستک'),
(1024, 29, 'کوهیچ'),
(1036, 29, 'کیش'),
(1052, 29, 'گروک'),
(1085, 29, 'گوهران'),
(1106, 29, 'لمزان'),
(1115, 29, 'لیردف'),
(1230, 29, 'میناب'),
(1318, 29, 'هرمز'),
(1322, 29, 'هشتبندی'),
(1338, 29, 'هنگوییه'),
(17, 30, 'آجین'),
(79, 30, 'ازندریان'),
(84, 30, 'اسدآباد'),
(92, 30, 'اسلام شهر آق گل'),
(196, 30, 'برزول'),
(249, 30, 'بهار'),
(329, 30, 'تویسرکان'),
(360, 30, 'جورقان'),
(364, 30, 'جوکار'),
(526, 30, 'دمق'),
(577, 30, 'رزن'),
(632, 30, 'زنگنه'),
(653, 30, 'سامن'),
(684, 30, 'سرکان'),
(808, 30, 'شیرین سو'),
(813, 30, 'صالح آباد'),
(869, 30, 'فامنین'),
(882, 30, 'فرسفج'),
(900, 30, 'فیروزان'),
(918, 30, 'قروه درگزین'),
(946, 30, 'قهاوند'),
(968, 30, 'کبودرآهنگ'),
(975, 30, 'کرفس'),
(1057, 30, 'گل تپه'),
(1088, 30, 'گیان'),
(1094, 30, 'لالجین'),
(1163, 30, 'مریانج'),
(1187, 30, 'ملایر'),
(1205, 30, 'مهاجران'),
(1283, 30, 'نهاوند'),
(1334, 30, 'همدان'),
(45, 31, 'ابرکوه'),
(53, 31, 'احمدآباد'),
(66, 31, 'اردکان'),
(99, 31, 'اشکذر'),
(176, 31, 'بافق'),
(186, 31, 'بخ'),
(209, 31, 'بفروییه'),
(248, 31, 'بهاباد'),
(317, 31, 'تفت'),
(428, 31, 'حمیدیا'),
(457, 31, 'خضرآباد'),
(612, 31, 'زارچ'),
(759, 31, 'شاهدیه'),
(849, 31, 'عقدا'),
(1162, 31, 'مروست'),
(1211, 31, 'مهردشت'),
(1213, 31, 'مهریز'),
(1221, 31, 'میبد'),
(1241, 31, 'ندوشن'),
(1288, 31, 'نیر'),
(1316, 31, 'هرات'),
(1349, 31, 'یزد');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `pic` text COLLATE utf8mb3_persian_ci,
  `address_iframe` text COLLATE utf8mb3_persian_ci,
  `address` text COLLATE utf8mb3_persian_ci,
  `phone` text COLLATE utf8mb3_persian_ci,
  `mobile` text COLLATE utf8mb3_persian_ci,
  `fax` text COLLATE utf8mb3_persian_ci,
  `email` text COLLATE utf8mb3_persian_ci,
  `working_hours` varchar(200) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `telegram` text COLLATE utf8mb3_persian_ci,
  `instagram` text COLLATE utf8mb3_persian_ci,
  `facebook` text COLLATE utf8mb3_persian_ci,
  `twitter` text COLLATE utf8mb3_persian_ci,
  `whatsapp` text COLLATE utf8mb3_persian_ci,
  `youtube` text COLLATE utf8mb3_persian_ci,
  `whatsapp_car` varchar(20) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `whatsapp_group` text COLLATE utf8mb3_persian_ci,
  `links` text COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `title`, `pic`, `address_iframe`, `address`, `phone`, `mobile`, `fax`, `email`, `working_hours`, `telegram`, `instagram`, `facebook`, `twitter`, `whatsapp`, `youtube`, `whatsapp_car`, `whatsapp_group`, `links`, `created_at`, `updated_at`) VALUES
(1, 'هاپو لند', NULL, 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3008.0361168030327!2d28.98976137608834!3d41.0682031713421!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cab7f88e19101d%3A0xd044bfc082d96c51!2seOfis%20-%20%C5%9Ei%C5%9Fli%20Trump%20Tower!5e0!3m2!1str!2str!4v1735641316084!5m2!1str!2str\"', 'تهران، خیابان پاسداران، خیابان گلستان، مجتمع رویال، پلاک ۱۲ (دفتر مرکزی)', '02112345678,0212355687', NULL, NULL, 'Support@hapoland.com', 'شنبه تا چهارشنبه: ۹ صبح تا ۲۱ شب پنج‌شنبه \r\nو روزهای تعطیل: ۱۰ صبح تا ۱۸ عصر', 'https://t.me/HapoLand', 'https://instagram.com/HapoLand', NULL, 'https://twitter.com/HapoLand', '989177388706', NULL, '989177388706', 'https://whatsapp.com/HapoLand', NULL, NULL, '2026-08-05 00:56:05');

-- --------------------------------------------------------

--
-- Table structure for table `contact_forms`
--

DROP TABLE IF EXISTS `contact_forms`;
CREATE TABLE IF NOT EXISTS `contact_forms` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `email` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `subject` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `message` longtext COLLATE utf8mb3_persian_ci,
  `seen` enum('yes','no') COLLATE utf8mb3_persian_ci DEFAULT 'no',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `contact_forms`
--

INSERT INTO `contact_forms` (`id`, `name`, `email`, `phone`, `subject`, `message`, `seen`, `created_at`, `updated_at`) VALUES
(1, 'zohreheslami99@gmail.com', 'developer', NULL, NULL, 'این یک پیام تست است', 'yes', '2026-07-26 06:18:03', '2026-07-27 05:10:49'),
(2, 'admin', 'zohreheslami99@gmail.com', NULL, NULL, 'سبسشبسبس', 'no', '2026-08-01 04:39:07', '2026-08-01 04:39:07');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
CREATE TABLE IF NOT EXISTS `coupons` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('percent','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` bigint UNSIGNED NOT NULL,
  `usage_limit` int UNSIGNED DEFAULT NULL,
  `start_at` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

DROP TABLE IF EXISTS `discounts`;
CREATE TABLE IF NOT EXISTS `discounts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` bigint UNSIGNED NOT NULL,
  `quantity` int UNSIGNED DEFAULT '0',
  `limit_user` int UNSIGNED DEFAULT '0',
  `expires_at` timestamp NOT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `discounts_code_unique` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` text COLLATE utf8mb3_persian_ci,
  `answer` longtext COLLATE utf8mb3_persian_ci,
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `sort` int DEFAULT '1000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `status`, `sort`, `created_at`, `updated_at`) VALUES
(1, 'چطور می‌توانم برای پتم سفارش ثبت کنم؟', '<p>خیلی راحت! کافیه محصول مورد نظرتون (مثل غذای خشک، تشویقی، باکس حمل یا اسباب&zwnj;بازی) رو انتخاب کنید و دکمه &quot;افزودن به سبد هاپو&quot; رو بزنید. بعد از ورود به حساب کاربری، آدرس رو وارد کرده و پرداخت رو انجام بدید. سفارش شما با کلی عشق بسته&zwnj;بندی میشه و در کمترین زمان به دستتون می&zwnj;رسه تا پت دلبندتون رو خوشحال کنه.</p>\r\n', 'active', 2, '2026-07-26 06:37:25', '2026-07-26 06:40:00'),
(2, 'آیا تاریخ انقضای غذاها و مکمل‌ها بررسی می‌شود؟', '<p>بله، صد در صد! سلامت فرشته&zwnj;های کوچولوی شما خط قرمز ما در هاپو لند است. تمامی محصولات خوراکی و درمانی (از جمله برندهای رویال کنین، رفلکس، جوسرا و مکمل&zwnj;ها) قبل از ارسال توسط تیم انبار ما به دقت بررسی می&zwnj;شن تا مطمئن بشیم تاریخ انقضای معتبر و طولانی&zwnj;مدت دارن.</p>\r\n\r\n<h5>&nbsp;</h5>\r\n\r\n<h5>&nbsp;</h5>\r\n\r\n<h5>&nbsp;</h5>\r\n', 'active', 3, '2026-07-26 06:37:59', '2026-07-26 06:40:05'),
(3, 'شرایط بازگشت کالا در هاپو لند چطور است؟', '<p>اگه محصولی که به دستتون رسیده با سفارشتون مغایرت داره یا آسیب دیده، اصلا نگران نباشید. تا ۷ روز می&zwnj;تونید با &quot;پشتیبانی هاپویی&quot; ما تماس بگیرید تا کالا رو براتون تعویض کنیم. فقط یادتون باشه برای رعایت مسائل بهداشتی، غذاها، تشویقی&zwnj;ها و مکمل&zwnj;ها در صورت باز شدن پلمپ، قابل مرجوع کردن نیستن.</p>\r\n\r\n<h5>&nbsp;</h5>\r\n\r\n<h5>&nbsp;</h5>\r\n', 'active', 4, '2026-07-26 06:38:34', '2026-07-26 06:40:10'),
(4, 'آیا ارسال به شهرستان هم دارید؟ هزینه ارسال چقدر است؟', '<p>بله، ما به سراسر ایران ارسال داریم! سفارش&zwnj;های تهران با پیک مخصوص و سفارش&zwnj;های شهرستان از طریق پست پیشتاز ارسال می&zwnj;شن. هزینه ارسال بر اساس وزن مرسوله (مثلاً کیسه&zwnj;های سنگین غذای سگ یا خاک گربه) به&zwnj;صورت سیستمی محاسبه میشه و در مرحله پیش&zwnj;فاکتور به شما نمایش داده میشه.</p>\r\n', 'active', 5, '2026-07-26 06:39:09', '2026-07-26 06:40:14'),
(5, 'چطور می‌توانم برای انتخاب غذای مناسب پتم مشاوره بگیرم؟', '<p>تیم پشتیبانی ما که همگی از عاشقان حیوانات هستن، آماده راهنمایی شمان! می&zwnj;تونید از طریق چت آنلاین، تلگرام یا تماس تلفنی با ما در ارتباط باشید تا بر اساس شرایط پت شما (سن، نژاد، عقیم بودن یا حساسیت&zwnj;های غذایی) بهترین و مناسب&zwnj;ترین محصول رو بهتون پیشنهاد بدیم.</p>\r\n', 'active', 1, '2026-07-26 06:39:45', '2026-07-26 06:39:50');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
CREATE TABLE IF NOT EXISTS `galleries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int DEFAULT NULL,
  `file` text COLLATE utf8mb3_persian_ci,
  `type` enum('photo','video') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'photo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery_categories`
--

DROP TABLE IF EXISTS `gallery_categories`;
CREATE TABLE IF NOT EXISTS `gallery_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `text` longtext COLLATE utf8mb3_persian_ci,
  `pic` text COLLATE utf8mb3_persian_ci,
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `status_home` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'pending',
  `sort` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `landings`
--

DROP TABLE IF EXISTS `landings`;
CREATE TABLE IF NOT EXISTS `landings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_footer` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `titre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `link` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `footer` enum('customer_service','quick_links') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `seo_keywords` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `sort` int DEFAULT '1000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `landings_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `landings`
--

INSERT INTO `landings` (`id`, `title`, `title_footer`, `titre`, `text`, `link`, `slug`, `footer`, `seo_title`, `seo_description`, `seo_keywords`, `status`, `sort`, `created_at`, `updated_at`) VALUES
(1, 'پیگیری سفارشات', 'پیگیری سفارشات', 'پیگیری سفارشات', '<p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.</p>\r\n', '/Order_tracking', 'پیگیری-سفارشات', 'customer_service', 'پیگیری سفارشات', 'پیگیری سفارشات', 'پیگیری سفارشات,,سفارشات', 'active', 1, '2026-07-27 08:34:44', '2026-07-28 04:29:17'),
(3, 'رویه‌های بازگرداندن کالا', 'رویه‌های بازگرداندن کالا', 'رویه‌های بازگرداندن کالا', '<p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.</p>\r\n', '/return_procedures', 'رویه‌های-بازگرداندن-کالا', 'customer_service', NULL, NULL, NULL, 'active', 2, '2026-07-27 09:32:25', '2026-07-27 10:35:38'),
(4, 'شرایط و قوانین استفاده', 'شرایط و قوانین استفاده', 'شرایط و قوانین استفاده', '<p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.</p>\r\n', '/rules', 'شرایط-و-قوانین-استفاده', 'customer_service', NULL, NULL, NULL, 'active', 3, '2026-07-27 09:33:12', '2026-07-27 10:35:49'),
(5, 'حریم خصوصی پت‌ها', 'حریم خصوصی پت‌ها', 'حریم خصوصی پت‌ها', '<p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.</p>\r\n', '/privacy', 'حریم-خصوصی-پت‌ها', 'customer_service', NULL, NULL, NULL, 'active', 4, '2026-07-27 09:33:57', '2026-07-27 09:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `langs`
--

DROP TABLE IF EXISTS `langs`;
CREATE TABLE IF NOT EXISTS `langs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `langs_type` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `langs_id` int DEFAULT NULL,
  `col_name` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `lang` varchar(100) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `text` longtext COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lang_sets`
--

DROP TABLE IF EXISTS `lang_sets`;
CREATE TABLE IF NOT EXISTS `lang_sets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `lang` varchar(10) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `faker` varchar(20) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `align` enum('ltr','rtl') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'ltr',
  `status` enum('active','pending','default') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `sort` int DEFAULT NULL,
  `farsi_font` enum('yes','no') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'no',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `lang_sets`
--

INSERT INTO `lang_sets` (`id`, `title`, `lang`, `faker`, `align`, `status`, `sort`, `farsi_font`, `created_at`, `updated_at`) VALUES
(1, 'فارسی', 'fa', 'fa_IR', 'rtl', 'default', 1, 'yes', '2022-10-25 08:57:38', '2024-08-04 04:06:51');

-- --------------------------------------------------------

--
-- Table structure for table `menu_links`
--

DROP TABLE IF EXISTS `menu_links`;
CREATE TABLE IF NOT EXISTS `menu_links` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` enum('header','footer') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('customer_service','quick_links') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort` int DEFAULT '1000',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_links`
--

INSERT INTO `menu_links` (`id`, `title`, `url`, `location`, `type`, `sort`, `status`, `created_at`, `updated_at`) VALUES
(1, 'رویه‌های بازگرداندن کالا', '/refund-policy', 'footer', 'customer_service', 1000, 'pending', '2026-07-22 10:12:16', '2026-07-22 10:12:16'),
(2, 'شرایط و قوانین استفاده', '/terms', 'footer', 'customer_service', 1000, 'active', '2026-07-22 10:21:42', '2026-07-22 10:21:42'),
(3, 'حریم خصوصی پت‌ها', '/privacy-policy', 'footer', 'customer_service', 1000, 'active', '2026-07-22 10:22:25', '2026-07-22 10:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `metas`
--

DROP TABLE IF EXISTS `metas`;
CREATE TABLE IF NOT EXISTS `metas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name_page` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `title_page` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `link` text COLLATE utf8mb3_persian_ci,
  `keyword` text COLLATE utf8mb3_persian_ci,
  `description` text COLLATE utf8mb3_persian_ci,
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `schema` longtext COLLATE utf8mb3_persian_ci,
  `robots` text COLLATE utf8mb3_persian_ci,
  `canonical` text COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_06_21_122727_create_products_table', 1),
(2, '2026_06_21_122745_create_brands_table', 2),
(3, '2026_06_21_122757_create_categories_table', 3),
(4, '2026_06_21_123012_create_tags_table', 4),
(5, '2026_06_21_123025_create_product_tags_table', 5),
(6, '2026_06_21_123036_create_attributes_table', 6),
(8, '2026_06_21_123046_create_attribute_items_table', 7),
(10, '2026_06_21_123055_create_product_attributes_table', 8),
(11, '2026_06_21_123115_create_product_variants_table', 9),
(12, '2026_06_21_123125_create_product_variant_prices_table', 10),
(13, '2026_06_21_123139_create_wishlists_table', 11),
(14, '2026_06_21_123149_create_product_discounts_table', 12),
(15, '2026_06_21_123159_create_coupons_table', 13),
(16, '2026_06_21_123215_create_product_comments_table', 14),
(18, '2026_07_07_085207_create_discounts_table', 15),
(20, '2026_07_11_073647_create_service_products_table', 16),
(21, '2026_07_19_123045_create_product_comment_reactions_table', 17),
(24, '2026_07_26_043648_create_blog_comments_table', 20),
(23, '2026_07_22_115216_create_menu_links_table', 19),
(25, '2026_07_26_075941_create_newsletter_subscribers_table', 21),
(26, '2026_07_27_104623_create_landings_table', 22),
(27, '2026_07_28_123008_create_product_specs_table', 23),
(29, '2026_07_28_144139_create_service_product_items_table', 24),
(30, '2026_07_29_085208_create_service_items_table', 25),
(31, '2026_07_30_083319_create_product_questions_table', 26);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb3_persian_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) COLLATE utf8mb3_persian_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(27, 'App\\Models\\User', 3),
(30, 'App\\Models\\User', 4),
(30, 'App\\Models\\User', 5),
(30, 'App\\Models\\User', 6);

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `token` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subscribed_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `ip` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seen` enum('yes','no') COLLATE utf8mb4_unicode_ci DEFAULT 'no',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `status`, `token`, `subscribed_at`, `unsubscribed_at`, `ip`, `seen`, `created_at`, `updated_at`) VALUES
(1, 'zohreheslami99@gmail.com', 'active', NULL, NULL, NULL, NULL, 'yes', '2026-07-26 04:47:10', '2026-07-27 04:58:31'),
(2, 'behnam@gmail.com', 'active', NULL, NULL, NULL, NULL, 'yes', '2026-07-26 07:41:13', '2026-07-27 04:58:31');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `guard_name` varchar(191) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `table_name` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `title` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=234 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `table_name`, `title`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'permission_cat_list', 'web', NULL, 'نمایش', 1, '2022-10-23 13:55:08', '2022-10-23 13:55:08'),
(2, 'permission_cat_create', 'web', NULL, 'افزودن', 1, '2022-10-23 13:55:33', '2022-10-23 13:55:33'),
(3, 'permission_cat_edit', 'web', NULL, 'ویرایش', 1, '2022-10-23 13:57:10', '2022-10-23 13:57:10'),
(4, 'permission_cat_delete', 'web', NULL, 'حذف', 1, '2022-10-23 13:57:31', '2022-10-23 13:57:31'),
(5, 'permission_list', 'web', NULL, 'نمایش', 2, '2022-10-23 13:57:54', '2022-10-23 13:57:54'),
(6, 'permission_create', 'web', NULL, 'افزودن', 2, '2022-10-23 13:58:17', '2022-10-23 13:58:17'),
(7, 'permission_edit', 'web', NULL, 'ویرایش', 2, '2022-10-23 14:01:06', '2022-10-23 14:01:06'),
(8, 'permission_delete', 'web', NULL, 'حذف', 2, '2022-10-23 14:01:56', '2022-10-23 14:01:56'),
(9, 'role_list', 'web', NULL, 'نمایش', 3, '2022-10-23 14:02:18', '2022-10-23 14:02:18'),
(10, 'role_create', 'web', NULL, 'افزودن', 3, '2022-10-23 14:02:40', '2022-10-23 14:02:40'),
(11, 'role_edit', 'web', NULL, 'ویرایش', 3, '2022-10-23 14:05:24', '2022-10-23 14:05:24'),
(12, 'role_delete', 'web', NULL, 'حذف', 3, '2022-10-23 14:10:51', '2022-10-23 14:10:51'),
(13, 'slider_list', 'web', NULL, 'نمایش', 4, '2022-10-23 15:22:48', '2022-10-23 15:22:48'),
(14, 'slider_create', 'web', NULL, 'افزودن', 4, '2022-10-23 15:26:15', '2022-10-23 15:26:15'),
(15, 'slider_edit', 'web', NULL, 'ویرایش', 4, '2022-10-23 15:27:35', '2022-10-23 15:27:35'),
(16, 'slider_delete', 'web', NULL, 'حذف', 4, '2022-10-23 15:27:55', '2022-10-23 15:27:55'),
(18, 'profile_list', 'web', NULL, 'نمایش', 5, '2022-10-23 15:30:05', '2022-10-23 15:30:05'),
(20, 'profile_edit', 'web', NULL, 'ویرایش', 5, '2022-10-25 07:58:26', '2022-10-25 07:58:26'),
(21, 'meta_list', 'web', NULL, 'نمایش', 6, '2022-10-25 08:00:31', '2022-10-25 08:00:31'),
(22, 'meta_create', 'web', NULL, 'افزودن', 6, '2022-10-25 08:00:54', '2022-10-25 08:00:54'),
(23, 'meta_edit', 'web', NULL, 'ویرایش', 6, '2022-10-25 08:01:14', '2022-10-25 08:01:14'),
(24, 'meta_delete', 'web', NULL, 'حذف', 6, '2022-10-25 08:01:39', '2022-10-25 08:01:39'),
(26, 'about_list', 'web', NULL, 'نمایش', 7, '2022-10-25 08:03:10', '2022-10-25 08:19:09'),
(27, 'about_edit', 'web', NULL, 'ویرایش', 7, '2022-10-25 08:19:40', '2022-10-25 08:19:40'),
(28, 'contact_list', 'web', NULL, 'نمایش', 8, '2022-10-25 08:20:03', '2022-10-25 08:20:03'),
(29, 'contact_edit', 'web', NULL, 'ویرایش', 8, '2022-10-25 08:20:48', '2022-10-25 08:20:48'),
(30, 'setting_list', 'web', NULL, 'نمایش', 10, '2022-10-25 08:21:23', '2022-10-25 08:21:23'),
(31, 'setting_edit', 'web', NULL, 'ویرایش', 10, '2022-10-25 08:21:50', '2022-10-25 08:21:50'),
(32, 'upload_list', 'web', NULL, 'نمایش', 9, '2022-10-25 08:22:12', '2022-10-25 08:22:12'),
(33, 'upload_create', 'web', NULL, 'افزودن', 9, '2022-10-25 08:22:36', '2022-10-25 08:22:36'),
(34, 'upload_delete', 'web', NULL, 'حذف', 9, '2022-10-25 08:22:57', '2022-10-25 08:22:57'),
(35, 'lang_set_list', 'web', NULL, 'نمایش', 12, '2022-10-25 08:23:19', '2022-10-25 08:23:19'),
(36, 'lang_set_create', 'web', NULL, 'افزودن', 12, '2022-10-25 08:23:38', '2022-10-25 08:23:38'),
(37, 'lang_set_edit', 'web', NULL, 'ویرایش', 12, '2022-10-25 08:23:58', '2022-10-25 08:23:58'),
(38, 'lang_set_delete', 'web', NULL, 'حذف', 12, '2022-10-25 08:24:23', '2022-10-25 08:24:23'),
(39, 'lang_set_status', 'web', NULL, 'وضعیت', 12, '2022-10-25 08:24:47', '2022-10-25 08:24:47'),
(70, 'form_contact_list', 'web', NULL, 'نمایش', 20, '2022-10-28 12:26:50', '2022-10-28 12:26:50'),
(71, 'article_list', 'web', NULL, 'نمایش', 21, '2022-10-28 13:27:35', '2022-10-28 13:27:35'),
(72, 'article_create', 'web', NULL, 'افزودن', 21, '2022-10-28 13:27:53', '2022-10-28 13:27:53'),
(73, 'article_edit', 'web', NULL, 'ویرایش', 21, '2022-10-28 13:28:10', '2022-10-28 13:28:10'),
(74, 'article_delete', 'web', NULL, 'حذف', 21, '2022-10-28 13:28:30', '2022-10-28 13:28:30'),
(75, 'news_list', 'web', NULL, 'نمایش', 22, '2022-10-28 13:28:48', '2022-10-28 13:28:48'),
(76, 'news_create', 'web', NULL, 'افزودن', 22, '2022-10-28 13:29:07', '2022-10-28 13:29:07'),
(77, 'news_edit', 'web', NULL, 'ویرایش', 22, '2022-10-28 13:29:26', '2022-10-28 13:29:26'),
(78, 'news_delete', 'web', NULL, 'حذف', 22, '2022-10-28 13:29:43', '2022-10-28 13:29:43'),
(79, 'service_list', 'web', NULL, 'نمایش', 23, '2022-10-29 12:54:38', '2022-10-29 12:54:38'),
(80, 'service_create', 'web', NULL, 'افزودن', 23, '2022-10-29 12:55:01', '2022-10-29 12:55:01'),
(81, 'service_edit', 'web', NULL, 'ویرایش', 23, '2022-10-29 12:55:41', '2022-10-29 12:55:41'),
(82, 'service_delete', 'web', NULL, 'حذف', 23, '2022-10-29 12:56:03', '2022-10-29 12:56:03'),
(87, 'site_word_list', 'web', NULL, 'نمایش', 25, '2022-11-02 14:39:08', '2022-11-02 14:39:08'),
(88, 'site_word_create', 'web', NULL, 'افزودن', 25, '2022-11-02 14:39:53', '2022-11-02 14:39:53'),
(89, 'site_word_edit', 'web', NULL, 'ویرایش', 25, '2022-11-02 14:40:26', '2022-11-02 14:40:26'),
(90, 'site_word_delete', 'web', NULL, 'حذف', 25, '2022-11-02 14:40:58', '2022-11-02 14:40:58'),
(91, 'faq_list', 'web', NULL, 'نمایش', 26, '2022-11-04 22:12:44', '2022-11-04 22:12:44'),
(92, 'faq_create', 'web', NULL, 'افزودن', 26, '2022-11-04 22:12:55', '2022-11-04 22:12:55'),
(93, 'faq_edit', 'web', NULL, 'ویرایش', 26, '2022-11-04 22:13:42', '2022-11-04 22:13:42'),
(94, 'faq_delete', 'web', NULL, 'حذف', 26, '2022-11-04 22:13:53', '2022-11-04 22:13:53'),
(118, 'gallery_list', 'web', NULL, 'نمایش', 29, '2022-11-11 17:11:28', '2022-11-11 17:11:28'),
(119, 'gallery_create', 'web', NULL, 'افزودن', 29, '2022-11-11 17:11:57', '2022-11-11 17:11:57'),
(120, 'gallery_edit', 'web', NULL, 'ویرایش', 29, '2022-11-11 17:12:07', '2022-11-11 17:12:07'),
(121, 'gallery_delete', 'web', NULL, 'حذف', 29, '2022-11-11 17:12:17', '2022-11-11 17:12:17'),
(122, 'gallery_status', 'web', NULL, 'وضعیت', 29, '2022-11-11 17:12:27', '2022-11-11 17:12:27'),
(123, 'gallery_sort', 'web', NULL, 'مرتب سازی', 29, '2022-11-11 17:12:55', '2022-11-11 17:12:55'),
(140, 'article_sort', 'web', NULL, 'مرتب سازی', 21, '2023-04-01 06:58:01', '2023-04-01 06:58:01'),
(141, 'news_sort', 'web', NULL, 'مرتب سازی', 22, '2023-04-01 06:58:32', '2023-04-01 06:58:32'),
(142, 'faq_sort', 'web', NULL, 'مرتب سازی', 26, '2023-04-01 06:58:57', '2023-04-01 06:58:57'),
(143, 'service_sort', 'web', NULL, 'مرتب سازی', 23, '2023-04-01 06:59:19', '2023-04-01 06:59:19'),
(144, 'user_list', 'web', NULL, 'نمایش', 37, '2023-05-28 16:10:17', '2023-05-28 16:10:17'),
(145, 'user_create', 'web', NULL, 'افزودن', 37, '2023-05-28 16:10:33', '2023-05-28 16:10:33'),
(146, 'user_edit', 'web', NULL, 'ویرایش', 37, '2023-05-28 16:10:46', '2023-05-28 16:10:46'),
(147, 'user_delete', 'web', NULL, 'حذف', 37, '2023-05-28 16:11:03', '2023-05-28 16:11:03'),
(148, 'user_status', 'web', NULL, 'وضعیت', 37, '2023-05-28 16:12:41', '2023-05-28 16:12:41'),
(149, 'product_category_list', 'web', NULL, 'نمایش', 43, '2023-05-28 16:13:10', '2023-05-28 16:13:10'),
(150, 'product_category_create', 'web', NULL, 'افزودن', 43, '2023-05-28 16:13:29', '2023-05-28 16:13:29'),
(151, 'product_category_edit', 'web', NULL, 'ویرایش', 43, '2023-05-28 16:13:45', '2023-05-28 16:13:45'),
(152, 'product_category_delete', 'web', NULL, 'حذف', 43, '2023-05-28 16:13:59', '2023-05-28 16:13:59'),
(153, 'product_category_sort', 'web', NULL, 'مرتب سازی', 43, '2023-05-28 16:14:20', '2023-05-28 16:14:20'),
(154, 'product_list', 'web', NULL, 'نمایش', 36, '2023-05-28 16:14:33', '2023-05-28 16:14:33'),
(155, 'product_edit', 'web', NULL, 'ویرایش', 36, '2023-05-28 16:14:52', '2023-05-28 16:14:52'),
(156, 'product_create', 'web', NULL, 'افزودن', 36, '2023-05-28 16:15:10', '2023-05-28 16:15:10'),
(157, 'product_delete', 'web', NULL, 'حذف', 36, '2023-05-28 16:15:29', '2023-05-28 16:15:29'),
(158, 'upload_sitemap_list', 'web', NULL, 'نمایش', 39, '2024-07-08 12:21:58', '2024-07-08 12:21:58'),
(159, 'upload_robot_list', 'web', NULL, 'نمایش', 38, '2024-07-08 12:22:15', '2024-07-08 12:22:15'),
(160, 'upload_sitemap_edit', 'web', NULL, 'ویرایش', 39, '2024-07-08 12:22:31', '2024-07-08 12:22:31'),
(161, 'upload_robot_edit', 'web', NULL, 'ویرایش', 38, '2024-07-08 12:22:55', '2024-07-08 12:22:55'),
(162, 'media_list', 'web', NULL, 'نمایش', 40, '2024-08-04 04:00:19', '2024-08-04 04:00:19'),
(163, 'media_edit_alt', 'web', NULL, 'ویرایش', 40, '2024-08-04 04:00:45', '2024-08-04 04:00:45'),
(164, 'brand_list', 'web', NULL, 'نمایش', 44, '2026-06-24 06:42:49', '2026-06-24 06:42:49'),
(165, 'brand_create', 'web', NULL, 'افزودن', 44, '2026-06-24 06:43:11', '2026-06-24 06:43:11'),
(166, 'brand_edit', 'web', NULL, 'ویرایش', 44, '2026-06-24 06:43:44', '2026-06-24 06:43:44'),
(167, 'brand_delete', 'web', NULL, 'حذف', 44, '2026-06-24 06:44:11', '2026-06-24 06:44:11'),
(168, 'brand_sort', 'web', NULL, 'مرتب سازی', 44, '2026-06-24 06:44:44', '2026-06-24 06:44:44'),
(169, 'product_variant_list', 'web', NULL, 'نمایش', 47, '2026-06-24 06:45:54', '2026-06-24 06:45:54'),
(170, 'product_variant_create', 'web', NULL, 'افزودن', 47, '2026-06-24 06:46:48', '2026-06-24 06:46:48'),
(171, 'product_variant_edit', 'web', NULL, 'ویرایش', 47, '2026-06-24 06:47:16', '2026-06-24 06:47:16'),
(172, 'product_variant_delete', 'web', NULL, 'حذف', 47, '2026-06-24 06:47:57', '2026-06-24 06:47:57'),
(173, 'product_discount_list', 'web', NULL, 'نمایش', 49, '2026-06-24 07:01:31', '2026-06-24 07:01:31'),
(174, 'product_discount_create', 'web', NULL, 'افزودن', 49, '2026-06-24 07:01:53', '2026-06-24 07:01:53'),
(175, 'product_discount_edit', 'web', NULL, 'ویرایش', 49, '2026-06-24 07:02:19', '2026-06-24 07:02:19'),
(176, 'product_discount_delete', 'web', NULL, 'حذف', 49, '2026-06-24 07:02:46', '2026-06-24 07:02:46'),
(177, 'product_feature_list', 'web', NULL, 'نمایش', 41, '2026-06-24 07:03:14', '2026-06-24 07:03:14'),
(178, 'product_feature_create', 'web', NULL, 'افزودن', 41, '2026-06-24 07:05:06', '2026-06-24 07:05:06'),
(179, 'product_feature_edit', 'web', NULL, 'ویرایش', 41, '2026-06-24 07:05:24', '2026-06-24 07:05:24'),
(180, 'product_feature_delete', 'web', NULL, 'حذف', 41, '2026-06-24 07:05:48', '2026-06-24 07:05:48'),
(181, 'tag_list', 'web', NULL, 'نمایش', 45, '2026-06-24 07:06:47', '2026-06-24 07:06:47'),
(182, 'tag_create', 'web', NULL, 'افزودن', 45, '2026-06-24 07:07:09', '2026-06-24 07:07:09'),
(183, 'tag_edit', 'web', NULL, 'ویرایش', 45, '2026-06-24 07:07:29', '2026-06-24 07:07:29'),
(184, 'tag_delete', 'web', NULL, 'حذف', 45, '2026-06-24 07:07:48', '2026-06-24 07:07:48'),
(185, 'tag_sort', 'web', NULL, 'مرتب سازی', 45, '2026-06-24 07:08:25', '2026-06-24 07:08:25'),
(186, 'favorite_list', 'web', NULL, 'نمایش', 48, '2026-06-24 07:09:39', '2026-06-24 07:09:39'),
(187, 'favorite_delete', 'web', NULL, 'حذف', 48, '2026-06-24 07:10:07', '2026-06-24 07:10:07'),
(188, 'coupon_list', 'web', NULL, 'نمایش', 50, '2026-06-24 08:01:16', '2026-06-24 08:01:16'),
(189, 'coupon_create', 'web', NULL, 'افزودن', 50, '2026-06-24 08:02:08', '2026-06-24 08:02:08'),
(190, 'coupon_edit', 'web', NULL, 'ویرایش', 50, '2026-06-24 08:02:34', '2026-06-24 08:02:34'),
(191, 'coupon_delete', 'web', NULL, 'حذف', 50, '2026-06-24 08:02:56', '2026-06-24 08:02:56'),
(192, 'coupon_sort', 'web', NULL, 'مرتب سازی', 50, '2026-06-24 08:03:28', '2026-06-24 08:03:28'),
(193, 'coupon_status', 'web', NULL, 'وضعیت', 50, '2026-06-24 08:04:01', '2026-06-24 08:04:01'),
(194, 'product_feature_categories_item_list', 'web', NULL, 'نمایش', 42, '2026-06-24 08:05:50', '2026-06-24 08:05:50'),
(195, 'product_feature_categories_item_create', 'web', NULL, 'افزودن', 42, '2026-06-24 08:06:13', '2026-06-24 08:06:13'),
(196, 'product_feature_categories_item_edit', 'web', NULL, 'ویرایش', 42, '2026-06-24 08:06:35', '2026-06-24 08:06:35'),
(197, 'product_feature_categories_item_delete', 'web', NULL, 'حذف', 42, '2026-06-24 08:07:05', '2026-06-24 08:07:05'),
(198, 'brand_status', 'web', NULL, 'وضعیت', 44, '2026-06-24 08:32:01', '2026-06-24 08:32:01'),
(199, 'product_feature_sort', 'web', NULL, 'مرتب سازی', 41, '2026-06-27 02:59:06', '2026-06-27 02:59:06'),
(200, 'product_feature_status', 'web', NULL, 'وضعیت', 41, '2026-06-27 02:59:30', '2026-06-27 02:59:30'),
(201, 'tag_status', 'web', NULL, 'وضعیت', 45, '2026-07-08 04:01:29', '2026-07-08 04:01:29'),
(202, 'banner_list', 'web', NULL, 'نمایش', 51, '2026-07-20 04:23:55', '2026-07-20 04:23:55'),
(203, 'banner_create', 'web', NULL, 'افزودن', 51, '2026-07-20 04:24:17', '2026-07-20 04:24:17'),
(204, 'banner_edit', 'web', NULL, 'ویرایش', 51, '2026-07-20 04:24:42', '2026-07-20 04:24:42'),
(205, 'banner_delete', 'web', NULL, 'حذف', 51, '2026-07-20 04:25:04', '2026-07-20 04:25:04'),
(206, 'blog_list', 'web', NULL, 'نمایش', 52, '2026-07-21 11:03:56', '2026-07-21 11:03:56'),
(207, 'blog_create', 'web', NULL, 'افزودن', 52, '2026-07-21 11:04:18', '2026-07-21 11:04:18'),
(208, 'blog_edit', 'web', NULL, 'ویرایش', 52, '2026-07-21 11:04:43', '2026-07-21 11:04:43'),
(209, 'blog_delete', 'web', NULL, 'حذف', 52, '2026-07-21 11:05:08', '2026-07-21 11:05:08'),
(210, 'blog_status', 'web', NULL, 'وضعیت', 52, '2026-07-21 11:05:39', '2026-07-21 11:05:39'),
(211, 'blog_sort', 'web', NULL, 'مرتب سازی', 52, '2026-07-21 11:06:28', '2026-07-21 11:06:28'),
(212, 'blog_categor_list', 'web', NULL, 'نمایش', 53, '2026-07-21 11:20:12', '2026-07-21 11:20:12'),
(213, 'blog_categor_create', 'web', NULL, 'افزودن', 53, '2026-07-21 11:20:38', '2026-07-21 11:20:38'),
(214, 'blog_categor_edit', 'web', NULL, 'ویرایش', 53, '2026-07-21 11:20:55', '2026-07-21 11:20:55'),
(215, 'blog_categor_delete', 'web', NULL, 'حذف', 53, '2026-07-21 11:21:17', '2026-07-21 11:21:17'),
(216, 'blog_categor_status', 'web', NULL, 'وضعیت', 53, '2026-07-21 11:21:36', '2026-07-21 11:21:36'),
(217, 'blog_categor_sort', 'web', NULL, 'مرتب سازی', 53, '2026-07-22 03:52:10', '2026-07-22 03:52:10'),
(222, 'service_product_list', 'web', NULL, 'نمایش', 55, '2026-07-27 05:56:11', '2026-07-27 05:56:11'),
(223, 'service_product_create', 'web', NULL, 'افزودن', 55, '2026-07-27 05:56:39', '2026-07-27 05:56:39'),
(224, 'service_product_edit', 'web', NULL, 'ویرایش', 55, '2026-07-27 05:56:55', '2026-07-27 05:56:55'),
(225, 'service_product_delete', 'web', NULL, 'حذف', 55, '2026-07-27 05:57:20', '2026-07-27 05:57:20'),
(226, 'service_product_status', 'web', NULL, ' وضعیت', 55, '2026-07-27 05:57:52', '2026-07-27 05:57:52'),
(227, 'landing_list', 'web', NULL, 'نمایش', 56, '2026-07-27 07:29:44', '2026-07-27 07:29:44'),
(228, 'landing_create', 'web', NULL, 'افزودن', 56, '2026-07-27 07:30:05', '2026-07-27 07:30:05'),
(229, 'landing_edit', 'web', NULL, 'ویرایش', 56, '2026-07-27 07:30:30', '2026-07-27 07:30:30'),
(230, 'landing_delete', 'web', NULL, 'حذف', 56, '2026-07-27 07:30:56', '2026-07-27 07:30:56'),
(231, 'landing_sort', 'web', NULL, 'سورت', 56, '2026-07-27 07:31:22', '2026-07-27 07:31:22'),
(232, 'landing_status', 'web', NULL, 'وضعیت', 56, '2026-07-27 07:31:51', '2026-07-27 07:31:51'),
(233, 'user_fastlogin', 'web', NULL, 'ورود سریع', 37, '2026-08-06 00:12:16', '2026-08-06 00:43:58');

-- --------------------------------------------------------

--
-- Table structure for table `permission_cats`
--

DROP TABLE IF EXISTS `permission_cats`;
CREATE TABLE IF NOT EXISTS `permission_cats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `table_name` varchar(200) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `sort_by` int DEFAULT NULL,
  `access_list_code` varchar(200) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `access_code` varchar(200) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `permission_cats`
--

INSERT INTO `permission_cats` (`id`, `table_name`, `sort_by`, `access_list_code`, `access_code`) VALUES
(1, 'جداول', 1, 'permission_cat_list', 'permission_cat'),
(2, 'مجوز', 2, 'permission_list', 'permission'),
(3, 'سطح دسترسی', 3, 'role_list', 'role'),
(4, 'اسلایدر', 4, 'slider_list', 'slider'),
(5, 'پروفایل', 5, 'profile_list', 'profile'),
(6, 'سئو(Meta)', 6, 'meta_list', 'meta'),
(7, 'درباره ما', 7, 'about_list', 'about'),
(8, 'تماس با ما', 8, 'contact_list', 'contact'),
(9, 'آپلود فایل', 9, 'upload_list', 'upload'),
(10, 'تنظیمات سایت', 10, 'setting_list', 'setting'),
(12, 'زبان های سایت', 12, 'lang_set_create', 'lang_set'),
(20, 'فرم تماس', 20, 'form_contact_list', 'form_contact'),
(21, 'مقالات', 21, 'article_list', 'article'),
(22, 'اخبار', 22, 'news_list', 'news'),
(23, 'خدمات', 23, 'service_list', 'service'),
(25, 'واژه های ثابت', 25, 'site_word_create', 'site_word'),
(26, 'سوالات متداول', 26, 'faq_list', 'faq'),
(29, 'گالری', 29, 'gallery_list', 'gallery'),
(36, 'محصولات', 35, 'product_list', 'product'),
(37, 'کاربران', 21, 'user_list', 'user'),
(38, 'روبوتس', 22, 'upload_robot_list', 'upload_robot'),
(39, 'سایت مپ', 23, 'upload_sitemap_list', 'upload_sitemap'),
(40, 'مدیا', 24, 'media_list', 'media'),
(41, 'ویژگی های محصول', 25, 'product_feature_list', 'product_feature'),
(42, 'ایتم ویژگی های محصول', 26, 'product_feature_categories_item_list', 'product_feature_categories_item'),
(43, 'دسته بندی محصول', 27, 'product_category_list', 'product_category'),
(44, 'برند', 28, 'brand_list', 'brand'),
(45, 'تگهای محصول', 29, 'tag_list', 'tag'),
(47, 'مدل محصول', 30, 'product_variant_list', 'product_variant'),
(48, 'علاقمندی ها', 31, 'favorite_list', 'favorite'),
(49, 'تخفیف محصول', 32, 'product_discount_list', 'product_discount'),
(50, 'تخفیف ', 33, 'coupon_list', 'coupon'),
(51, 'بنر', 33, 'banner_list', 'banner'),
(52, 'بلاگ', 34, 'blog_list', 'blog'),
(53, 'دسته بندی بلاگ', 35, 'blog_categor_list', 'blog_categor'),
(55, 'سرویس', 37, 'service_product_list', 'service_product'),
(56, 'صفحه فرود', 38, 'landing_list', 'landing');

-- --------------------------------------------------------

--
-- Table structure for table `photos`
--

DROP TABLE IF EXISTS `photos`;
CREATE TABLE IF NOT EXISTS `photos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pictures_id` int DEFAULT NULL,
  `pictures_type` varchar(300) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `type` varchar(150) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `path` text COLLATE utf8mb3_persian_ci,
  `thumbnail` text COLLATE utf8mb3_persian_ci,
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `opt` enum('yes','no') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'no',
  `alt` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `photos`
--

INSERT INTO `photos` (`id`, `pictures_id`, `pictures_type`, `type`, `path`, `thumbnail`, `status`, `opt`, `alt`, `created_at`, `updated_at`) VALUES
(11, 3, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product/1405-04-27/1784378867/photo-204d1164bcb075e2d7a9d7b3ac593f5a.jpg', NULL, 'active', 'no', NULL, '2026-07-18 12:47:47', '2026-07-18 12:47:47'),
(12, 3, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos1405-04-27/1784378867/photo-204d1164bcb075e2d7a9d7b3ac593f5a.jpg', NULL, 'active', 'no', NULL, '2026-07-18 12:47:47', '2026-07-18 12:47:47'),
(17, 4, 'App\\Models\\Attribute', 'photo', 'assets/admin/uploads/attribute/1405-04-29/1784532322/product_cover_2.webp', NULL, 'active', 'no', NULL, '2026-07-20 07:25:22', '2026-07-20 07:25:22'),
(18, 3, 'App\\Models\\Attribute', 'photo', 'assets/admin/uploads/attribute/1405-04-29/1784532333/product_cover_1.webp', NULL, 'active', 'no', NULL, '2026-07-20 07:25:33', '2026-07-20 07:25:33'),
(22, 6, 'App\\Models\\Category', 'photo', 'assets/admin/uploads/product-category/1405-04-30/1784616897/da20e959-2b57-46ea-afc7-a9f65ee92d59.webp', 'assets/admin/uploads/product-category/1405-04-30/1784616897/thumbs/da20e959-2b57-46ea-afc7-a9f65ee92d59.webp', 'active', 'no', NULL, '2026-07-21 06:55:05', '2026-07-21 06:55:05'),
(23, 6, 'App\\Models\\Category', 'icon', 'assets/admin/uploads/product-category/icon/1405-04-30/1784616905/f122e373-bc7d-4520-b989-dc670a123bbc.webp', 'assets/admin/uploads/product-category/icon/1405-04-30/1784616905/thumbs/f122e373-bc7d-4520-b989-dc670a123bbc.webp', 'active', 'no', NULL, '2026-07-21 06:55:05', '2026-07-21 06:55:05'),
(24, 2, 'App\\Models\\Category', 'photo', 'assets/admin/uploads/product-category/1405-04-30/1784616958/5115df0a-82e3-45b3-8ce9-4c8719053a6b.webp', 'assets/admin/uploads/product-category/1405-04-30/1784616958/thumbs/5115df0a-82e3-45b3-8ce9-4c8719053a6b.webp', 'active', 'no', NULL, '2026-07-21 06:56:01', '2026-07-21 06:56:01'),
(25, 2, 'App\\Models\\Category', 'icon', 'assets/admin/uploads/product-category/icon/1405-04-30/1784618024/01344a76-ecb1-4bfc-8e5c-4d44414c07c3.webp', 'assets/admin/uploads/product-category/icon/1405-04-30/1784618024/thumbs/01344a76-ecb1-4bfc-8e5c-4d44414c07c3.webp', 'active', 'no', NULL, '2026-07-21 07:13:44', '2026-07-21 07:13:44'),
(27, 7, 'App\\Models\\Category', 'icon', 'assets/admin/uploads/product-category/icon/1405-04-30/1784619938/bed4c3c4-5b56-4d6b-9adb-e558eb86ad33.webp', 'assets/admin/uploads/product-category/icon/1405-04-30/1784619938/thumbs/bed4c3c4-5b56-4d6b-9adb-e558eb86ad33.webp', 'active', 'no', NULL, '2026-07-21 07:45:39', '2026-07-21 07:45:39'),
(31, 4, 'App\\Models\\Slider', 'photo', 'assets/admin/uploads/setting/slider/1405-04-30/1784639777/43cd5b4e-e986-47fe-8274-50aea9cf21d2.webp', 'assets/admin/uploads/setting/slider/1405-04-30/1784639777/thumbs/43cd5b4e-e986-47fe-8274-50aea9cf21d2.webp', 'active', 'no', NULL, '2026-07-21 13:16:19', '2026-07-21 13:16:19'),
(32, 2, 'App\\Models\\Slider', 'photo', 'assets/admin/uploads/setting/slider/1405-04-30/1784639875/bd5c5efb-01fa-4e61-be64-22ff950a08b5.webp', 'assets/admin/uploads/setting/slider/1405-04-30/1784639875/thumbs/bd5c5efb-01fa-4e61-be64-22ff950a08b5.webp', 'active', 'no', NULL, '2026-07-21 13:17:57', '2026-07-21 13:17:57'),
(33, 5, 'App\\Models\\Slider', 'photo', 'assets/admin/uploads/setting/slider/1405-04-30/1784639899/bff757d6-6cae-4c9e-8d66-08a500523b83.webp', 'assets/admin/uploads/setting/slider/1405-04-30/1784639899/thumbs/bff757d6-6cae-4c9e-8d66-08a500523b83.webp', 'active', 'no', NULL, '2026-07-21 13:18:20', '2026-07-21 13:18:20'),
(34, 1, 'App\\Models\\About', 'photo', 'assets/admin/uploads/setting/about/1405-04-30/1784641509/02a10600-d47f-482c-b238-1790e7256027.webp', 'assets/admin/uploads/setting/about/1405-04-30/1784641509/thumbs/02a10600-d47f-482c-b238-1790e7256027.webp', 'active', 'no', NULL, '2026-07-21 13:45:09', '2026-07-21 13:45:09'),
(35, 1, 'App\\Models\\About', 'video', 'assets/admin/uploads/setting/about/video/1405-04-30/1784642428_video.mp4', NULL, 'active', 'no', NULL, '2026-07-21 14:00:28', '2026-07-21 14:00:28'),
(36, 1, 'App\\Models\\Setting', 'logo', 'assets/admin/uploads/setting/site/1405-04-30/1784643271/dcce164a-c1ea-456b-930b-594202e927d9.webp', 'assets/admin/uploads/setting/site/1405-04-30/1784643271/thumbs/dcce164a-c1ea-456b-930b-594202e927d9.webp', 'active', 'no', NULL, '2026-07-21 14:14:31', '2026-07-21 14:14:31'),
(37, 1, 'App\\Models\\Setting', 'icon', 'assets/admin/uploads/setting/site/1405-04-30/1784643271/912a5681-c9a3-41e6-a5c4-d5461b8a2a4a.webp', 'assets/admin/uploads/setting/site/1405-04-30/1784643271/thumbs/912a5681-c9a3-41e6-a5c4-d5461b8a2a4a.webp', 'active', 'no', NULL, '2026-07-21 14:14:31', '2026-07-21 14:14:31'),
(40, 2, 'App\\Models\\Banner', 'photo', 'assets/admin/uploads/banners/1405-04-31/1784732186/c37c348d-5d36-4116-997a-3963730e800b.webp', 'assets/admin/uploads/banners/1405-04-31/1784732186/thumbs/c37c348d-5d36-4116-997a-3963730e800b.webp', 'active', 'no', NULL, '2026-07-22 14:56:27', '2026-07-22 14:56:27'),
(41, 3, 'App\\Models\\Banner', 'photo', 'assets/admin/uploads/banners/1405-04-31/1784732214/05cff5bb-2f8f-4790-a51e-a8a216b3e2b6.webp', 'assets/admin/uploads/banners/1405-04-31/1784732214/thumbs/05cff5bb-2f8f-4790-a51e-a8a216b3e2b6.webp', 'active', 'no', NULL, '2026-07-22 14:56:54', '2026-07-22 14:56:54'),
(44, 4, 'App\\Models\\Banner', 'photo', 'assets/admin/uploads/banners/1405-05-01/1784791431/1ed12cae-ca7e-4352-970c-d5a920025ac6.webp', 'assets/admin/uploads/banners/1405-05-01/1784791431/thumbs/1ed12cae-ca7e-4352-970c-d5a920025ac6.webp', 'active', 'no', NULL, '2026-07-23 07:23:52', '2026-07-23 07:23:52'),
(45, 5, 'App\\Models\\Banner', 'photo', 'assets/admin/uploads/banners/1405-05-01/1784791475/3d9f9b7f-0087-419e-b26e-cddc71abfdde.webp', 'assets/admin/uploads/banners/1405-05-01/1784791475/thumbs/3d9f9b7f-0087-419e-b26e-cddc71abfdde.webp', 'active', 'no', NULL, '2026-07-23 07:24:35', '2026-07-23 07:24:35'),
(48, 2, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product/1405-05-01/1784796299/683f31a5-81de-44ac-a772-fccfeea74616.webp', 'assets/admin/uploads/product/1405-05-01/1784796299/thumbs/683f31a5-81de-44ac-a772-fccfeea74616.webp', 'active', 'no', NULL, '2026-07-23 08:45:00', '2026-07-23 08:45:00'),
(49, 2, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-01/1784796300/db3de6ce-4d18-4277-bdd7-ea856cf33ee9.webp', 'assets/admin/uploads/product-photos/1405-05-01/1784796300/thumbs/db3de6ce-4d18-4277-bdd7-ea856cf33ee9.webp', 'active', 'no', NULL, '2026-07-23 08:45:00', '2026-07-23 08:45:00'),
(50, 2, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-01/1784796300/39728f2c-e4ee-49eb-9b99-b164bb5aa863.webp', 'assets/admin/uploads/product-photos/1405-05-01/1784796300/thumbs/39728f2c-e4ee-49eb-9b99-b164bb5aa863.webp', 'active', 'no', NULL, '2026-07-23 08:45:01', '2026-07-23 08:45:01'),
(51, 4, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product/1405-05-01/1784796356/4bab1d21-1118-4304-9277-204d6462cd4f.webp', 'assets/admin/uploads/product/1405-05-01/1784796356/thumbs/4bab1d21-1118-4304-9277-204d6462cd4f.webp', 'active', 'no', NULL, '2026-07-23 08:45:57', '2026-07-23 08:45:57'),
(52, 4, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-01/1784796357/381c52c7-b2d7-48e8-a9de-0ec1644d8cf4.webp', 'assets/admin/uploads/product-photos/1405-05-01/1784796357/thumbs/381c52c7-b2d7-48e8-a9de-0ec1644d8cf4.webp', 'active', 'no', NULL, '2026-07-23 08:45:57', '2026-07-23 08:45:57'),
(53, 2, 'App\\Models\\Blog', 'photo', 'assets/admin/uploads/blog/1405-05-01/1784796868/e0b8d892-18a5-4a5f-a7f7-cf891ef29953.webp', 'assets/admin/uploads/blog/1405-05-01/1784796868/thumbs/e0b8d892-18a5-4a5f-a7f7-cf891ef29953.webp', 'active', 'no', NULL, '2026-07-23 08:54:30', '2026-07-23 08:54:30'),
(55, 7, 'App\\Models\\Category', 'photo', 'assets/admin/uploads/product-category/1405-05-01/1784811491/2589a020-d60b-43e5-aa66-995940b14a31.webp', 'assets/admin/uploads/product-category/1405-05-01/1784811491/thumbs/2589a020-d60b-43e5-aa66-995940b14a31.webp', 'active', 'no', NULL, '2026-07-23 12:58:12', '2026-07-23 12:58:12'),
(58, 3, 'App\\Models\\Brand', 'photo', 'assets/admin/uploads/product/brand/1405-05-03/1784962927/a6f9b0d1-09e5-4753-8d3e-c8605a29e2fa.webp', 'assets/admin/uploads/product/brand/1405-05-03/1784962927/thumbs/a6f9b0d1-09e5-4753-8d3e-c8605a29e2fa.webp', 'active', 'no', NULL, '2026-07-25 07:02:07', '2026-07-25 07:02:07'),
(59, 4, 'App\\Models\\Brand', 'photo', 'assets/admin/uploads/product/brand/1405-05-03/1784963227/4c322470-d81d-4b12-82f2-27eb024593dd.webp', 'assets/admin/uploads/product/brand/1405-05-03/1784963227/thumbs/4c322470-d81d-4b12-82f2-27eb024593dd.webp', 'active', 'no', NULL, '2026-07-25 07:07:07', '2026-07-25 07:07:07'),
(60, 6, 'App\\Models\\Brand', 'photo', 'assets/admin/uploads/product/brand/1405-05-03/1784964143/b7635f13-5f85-46aa-8fb0-c2d00741a902.webp', 'assets/admin/uploads/product/brand/1405-05-03/1784964143/thumbs/b7635f13-5f85-46aa-8fb0-c2d00741a902.webp', 'active', 'no', NULL, '2026-07-25 07:22:24', '2026-07-25 07:22:24'),
(62, 5, 'App\\Models\\Brand', 'photo', 'assets/admin/uploads/product/brand/1405-05-03/1784964334/36a9d4ec-5c51-4de7-b475-5f2974275c7f.webp', 'assets/admin/uploads/product/brand/1405-05-03/1784964334/thumbs/36a9d4ec-5c51-4de7-b475-5f2974275c7f.webp', 'active', 'no', NULL, '2026-07-25 07:25:35', '2026-07-25 07:25:35'),
(63, 3, 'App\\Models\\Blog', 'photo', 'assets/admin/uploads/product-category/1405-05-03/1784983189/bf6b5c68-ccb5-4c42-9092-49f15963f311.webp', 'assets/admin/uploads/product-category/1405-05-03/1784983189/thumbs/bf6b5c68-ccb5-4c42-9092-49f15963f311.webp', 'active', 'no', NULL, '2026-07-25 12:39:50', '2026-07-25 12:39:50'),
(64, 1, 'App\\Models\\ServiceProduct', 'icon', 'assets/admin/uploads/product/service/1405-05-05/1785145604/f3a44c41-3906-4623-b705-be705e1f150d.webp', 'assets/admin/uploads/product/service/1405-05-05/1785145604/thumbs/f3a44c41-3906-4623-b705-be705e1f150d.webp', 'active', 'no', NULL, '2026-07-27 09:46:51', '2026-07-27 09:46:51'),
(65, 2, 'App\\Models\\ServiceProduct', 'icon', 'assets/admin/uploads/product/service/1405-05-05/1785146571/409be896-c3cc-4d4f-b60a-a0e5efcabf1c.webp', 'assets/admin/uploads/product/service/1405-05-05/1785146571/thumbs/409be896-c3cc-4d4f-b60a-a0e5efcabf1c.webp', 'active', 'no', NULL, '2026-07-27 10:02:51', '2026-07-27 10:02:51'),
(66, 3, 'App\\Models\\ServiceProduct', 'icon', 'assets/admin/uploads/product/service/1405-05-05/1785146595/072085b5-52d2-45d2-9ff8-05e4a64c9e48.webp', 'assets/admin/uploads/product/service/1405-05-05/1785146595/thumbs/072085b5-52d2-45d2-9ff8-05e4a64c9e48.webp', 'active', 'no', NULL, '2026-07-27 10:03:15', '2026-07-27 10:03:15'),
(67, 4, 'App\\Models\\ServiceProduct', 'icon', 'assets/admin/uploads/product/service/1405-05-05/1785146621/a48c0448-0a3e-41b2-8daf-2c91753af8d2.webp', 'assets/admin/uploads/product/service/1405-05-05/1785146621/thumbs/a48c0448-0a3e-41b2-8daf-2c91753af8d2.webp', 'active', 'no', NULL, '2026-07-27 10:03:41', '2026-07-27 10:03:41'),
(68, 5, 'App\\Models\\ServiceProduct', 'icon', 'assets/admin/uploads/product/service/1405-05-05/1785146638/e3c39342-4c50-4639-806b-71ecd674b5c8.webp', 'assets/admin/uploads/product/service/1405-05-05/1785146638/thumbs/e3c39342-4c50-4639-806b-71ecd674b5c8.webp', 'active', 'no', NULL, '2026-07-27 10:03:58', '2026-07-27 10:03:58'),
(70, 1, 'App\\Models\\Landing', 'photo', 'assets/admin/uploads/landing/1405-05-05/1785157298/e56b7dc5-3b4c-48e4-89ac-278575769336.webp', 'assets/admin/uploads/landing/1405-05-05/1785157298/thumbs/e56b7dc5-3b4c-48e4-89ac-278575769336.webp', 'active', 'no', NULL, '2026-07-27 13:01:38', '2026-07-27 13:01:38'),
(71, 3, 'App\\Models\\Landing', 'photo', 'assets/admin/uploads/landing/1405-05-05/1785157640/308f9632-694c-4b67-afba-e862009ace76.webp', 'assets/admin/uploads/landing/1405-05-05/1785157640/thumbs/308f9632-694c-4b67-afba-e862009ace76.webp', 'active', 'no', NULL, '2026-07-27 13:07:21', '2026-07-27 13:07:21'),
(72, 4, 'App\\Models\\Landing', 'photo', 'assets/admin/uploads/landing/1405-05-05/1785157660/95b15cbd-1709-42de-8b42-40de6b7478c6.webp', 'assets/admin/uploads/landing/1405-05-05/1785157660/thumbs/95b15cbd-1709-42de-8b42-40de6b7478c6.webp', 'active', 'no', NULL, '2026-07-27 13:07:40', '2026-07-27 13:07:40'),
(73, 5, 'App\\Models\\Landing', 'photo', 'assets/admin/uploads/landing/1405-05-05/1785157678/69fd0343-0deb-4ab4-b483-899cc19978ce.webp', 'assets/admin/uploads/landing/1405-05-05/1785157678/thumbs/69fd0343-0deb-4ab4-b483-899cc19978ce.webp', 'active', 'no', NULL, '2026-07-27 13:07:59', '2026-07-27 13:07:59'),
(75, 4, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785236145/c03d2c53-d2f5-48bd-902a-1bd3e9061825.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785236145/thumbs/c03d2c53-d2f5-48bd-902a-1bd3e9061825.webp', 'active', 'no', NULL, '2026-07-28 10:55:45', '2026-07-28 10:55:45'),
(76, 4, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785236145/0fe3a9cb-2829-444c-ac7f-96410ddb2018.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785236145/thumbs/0fe3a9cb-2829-444c-ac7f-96410ddb2018.webp', 'active', 'no', NULL, '2026-07-28 10:55:46', '2026-07-28 10:55:46'),
(77, 7, 'App\\Models\\Brand', 'photo', 'assets/admin/uploads/product/brand/1405-05-06/1785246098/0af5a585-0e11-415d-9eb7-8d92a46d8a61.webp', 'assets/admin/uploads/product/brand/1405-05-06/1785246098/thumbs/0af5a585-0e11-415d-9eb7-8d92a46d8a61.webp', 'active', 'no', NULL, '2026-07-28 13:41:39', '2026-07-28 13:41:39'),
(78, 6, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product-category/1405-05-06/1785246324/ca34cf61-638c-4b78-be8f-5c3c6c973ab0.webp', 'assets/admin/uploads/product-category/1405-05-06/1785246324/thumbs/ca34cf61-638c-4b78-be8f-5c3c6c973ab0.webp', 'active', 'no', NULL, '2026-07-28 13:45:25', '2026-07-28 13:45:25'),
(79, 6, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246325/aefaf481-babf-45d2-b45e-cb988dd5fc0d.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246325/thumbs/aefaf481-babf-45d2-b45e-cb988dd5fc0d.webp', 'active', 'no', NULL, '2026-07-28 13:45:25', '2026-07-28 13:45:25'),
(80, 6, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246325/73ef3988-d551-4a04-b468-5d77c111800b.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246325/thumbs/73ef3988-d551-4a04-b468-5d77c111800b.webp', 'active', 'no', NULL, '2026-07-28 13:45:26', '2026-07-28 13:45:26'),
(81, 6, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246326/c8b87cb8-e039-4a51-95a3-efe2cf4a61db.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246326/thumbs/c8b87cb8-e039-4a51-95a3-efe2cf4a61db.webp', 'active', 'no', NULL, '2026-07-28 13:45:26', '2026-07-28 13:45:26'),
(82, 7, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product-category/1405-05-06/1785246374/19d8329a-0686-44ec-ab97-a44a95e3a8ac.webp', 'assets/admin/uploads/product-category/1405-05-06/1785246374/thumbs/19d8329a-0686-44ec-ab97-a44a95e3a8ac.webp', 'active', 'no', NULL, '2026-07-28 13:46:14', '2026-07-28 13:46:14'),
(83, 7, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246374/60e9b9bb-eb27-4c6f-ac78-3ac59c3b555c.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246374/thumbs/60e9b9bb-eb27-4c6f-ac78-3ac59c3b555c.webp', 'active', 'no', NULL, '2026-07-28 13:46:14', '2026-07-28 13:46:14'),
(84, 7, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246374/fc814aef-12ca-4ca1-b4bc-0367445a8e06.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246374/thumbs/fc814aef-12ca-4ca1-b4bc-0367445a8e06.webp', 'active', 'no', NULL, '2026-07-28 13:46:15', '2026-07-28 13:46:15'),
(85, 7, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246375/2fe79534-7649-4722-9b38-95687ff57b2f.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246375/thumbs/2fe79534-7649-4722-9b38-95687ff57b2f.webp', 'active', 'no', NULL, '2026-07-28 13:46:15', '2026-07-28 13:46:15'),
(86, 8, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product-category/1405-05-06/1785246488/74161ef8-e4c8-4b42-a9c2-2b8e76982b97.webp', 'assets/admin/uploads/product-category/1405-05-06/1785246488/thumbs/74161ef8-e4c8-4b42-a9c2-2b8e76982b97.webp', 'active', 'no', NULL, '2026-07-28 13:48:09', '2026-07-28 13:48:09'),
(87, 8, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246489/0fc2b058-3d87-490b-bad8-2837e2d7906f.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246489/thumbs/0fc2b058-3d87-490b-bad8-2837e2d7906f.webp', 'active', 'no', NULL, '2026-07-28 13:48:09', '2026-07-28 13:48:09'),
(88, 8, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246489/d092a44f-595b-47c8-adb7-4342a36f98de.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246489/thumbs/d092a44f-595b-47c8-adb7-4342a36f98de.webp', 'active', 'no', NULL, '2026-07-28 13:48:09', '2026-07-28 13:48:09'),
(89, 8, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785246489/fee34a25-25a9-487d-aa13-3d1a53c95954.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785246489/thumbs/fee34a25-25a9-487d-aa13-3d1a53c95954.webp', 'active', 'no', NULL, '2026-07-28 13:48:10', '2026-07-28 13:48:10'),
(90, 5, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785248188/a362e787-8ce1-4ced-950a-3ecabf74fc65.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785248188/thumbs/a362e787-8ce1-4ced-950a-3ecabf74fc65.webp', 'active', 'no', NULL, '2026-07-28 14:16:28', '2026-07-28 14:16:28'),
(91, 5, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-06/1785248188/59eb337e-6d7b-435d-9301-690357f3c4b0.webp', 'assets/admin/uploads/product-photos/1405-05-06/1785248188/thumbs/59eb337e-6d7b-435d-9301-690357f3c4b0.webp', 'active', 'no', NULL, '2026-07-28 14:16:29', '2026-07-28 14:16:29'),
(92, 5, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product/1405-05-06/1785248220/6f8a0c4e-aead-44e2-92a8-26ca16f322c9.webp', 'assets/admin/uploads/product/1405-05-06/1785248220/thumbs/6f8a0c4e-aead-44e2-92a8-26ca16f322c9.webp', 'active', 'no', NULL, '2026-07-28 14:17:00', '2026-07-28 14:17:00'),
(93, 1, 'App\\Models\\User', 'photo', 'assets/admin/uploads/setting/profile/1405-05-15/1785992857/8b8560f7-aafe-4e3c-a49c-913fb3329ab2.webp', 'assets/admin/uploads/setting/profile/1405-05-15/1785992857/thumbs/8b8560f7-aafe-4e3c-a49c-913fb3329ab2.webp', 'active', 'no', NULL, '2026-08-06 05:07:42', '2026-08-06 05:07:42'),
(94, 9, 'App\\Models\\Product', 'photo', 'assets/admin/uploads/product-category/1405-05-15/1785993417/c2f45531-4b25-4d28-af51-5f5a541a01b8.webp', 'assets/admin/uploads/product-category/1405-05-15/1785993417/thumbs/c2f45531-4b25-4d28-af51-5f5a541a01b8.webp', 'active', 'no', NULL, '2026-08-06 05:16:57', '2026-08-06 05:16:57'),
(95, 9, 'App\\Models\\Product', 'gallery', 'assets/admin/uploads/product-photos/1405-05-15/1785993417/ab7e71e5-c0e1-4638-8455-74e437448d15.webp', 'assets/admin/uploads/product-photos/1405-05-15/1785993417/thumbs/ab7e71e5-c0e1-4638-8455-74e437448d15.webp', 'active', 'no', NULL, '2026-08-06 05:16:58', '2026-08-06 05:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `review` text COLLATE utf8mb4_unicode_ci,
  `seo_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `seo_keywords` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `schema_json` json DEFAULT NULL,
  `meta_robots` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand_id` bigint UNSIGNED DEFAULT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `tags` json DEFAULT NULL,
  `discount` int DEFAULT '0',
  `discount_status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'inactive',
  `special_offers` enum('active','pending') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `fast_shipping` enum('yes','no') COLLATE utf8mb4_unicode_ci DEFAULT 'no',
  `stock` int DEFAULT '0',
  `min_stock` int DEFAULT '0',
  `available` enum('instock','outofstock') COLLATE utf8mb4_unicode_ci DEFAULT 'instock',
  `views_count` bigint UNSIGNED DEFAULT '0',
  `sales_count` bigint UNSIGNED DEFAULT '0',
  `orders_count` bigint UNSIGNED DEFAULT '0',
  `sort` int DEFAULT '1000',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `seen` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_code_unique` (`code`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_category_id_foreign` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `title_en`, `code`, `slug`, `short_description`, `description`, `review`, `seo_title`, `seo_description`, `seo_keywords`, `schema_json`, `meta_robots`, `brand_id`, `category_id`, `tags`, `discount`, `discount_status`, `special_offers`, `fast_shipping`, `stock`, `min_stock`, `available`, `views_count`, `sales_count`, `orders_count`, `sort`, `status`, `seen`, `created_at`, `updated_at`) VALUES
(2, 'غذا خشک گربه وینستون طعم گوشت گاو و هویج', NULL, 'PET.260709', 'غذا-خشک-گربه-وینستون-طعم-گوشت-گاو-و-هویج', NULL, '<ul>\r\n	<li>مناسب گربه&nbsp;بالغ همه نژادها</li>\r\n	<li>دارای فرمولاسیون عالی مناسب برای گوارش حساس<br />\r\n	حاوی تائورین برای بینایی و قلب</li>\r\n	<li>حاوی اسید&zwnj;های چرب امگا 3 و 6<br />\r\n	ویتامین E مناسب برای پوست و مو</li>\r\n	<li>دارای فیبر بالا</li>\r\n	<li>مواد بسیار قابل هضم برای جذب مطلوب مواد مغذی</li>\r\n</ul>\r\n', NULL, 'غذا خشک گربه وینستون', 'غذا خشک گربه وینستون طعم گوشت گاو و هویج', 'وینستون,,غذا خشک سگ', NULL, NULL, 3, 9, '[\"3\", \"5\"]', 0, 'active', 'pending', 'no', 30, 15, 'instock', 0, 0, 0, 1000, 'active', 60, '2026-07-09 10:28:40', '2026-08-03 11:56:47'),
(4, 'غذای خشک سانی پت مناسب سگ بالغ نژاد بزرگ', 'Sunny Pet Dry Dog Food for Adult Large Breed Dogs', 'PET.260718', 'غذای-خشک-سانی-پت-مناسب-سگ-بالغ-نژاد-بزرگ', NULL, '<p>&bull;&nbsp;مناسب برای سگ بالغ نژاد بزرگ<br />\r\n&bull;&nbsp;دارای ترکیب متعادلی از مواد معدنی جهت حفاظت از سیستم ادراری<br />\r\n&bull;&nbsp;کمک به حفظ سیستم ایمنی<br />\r\n&bull;&nbsp;کاهش تشکیل پلاک ها دندانی<br />\r\n&bull;&nbsp;دارای ال کارنتین<br />\r\n&bull;&nbsp;قابلیت هضم بالا<br />\r\n&bull;&nbsp;تقویت سیستم ایمنی بدن<br />\r\n&bull;&nbsp;حاوی مرغ و برنج</p>\r\n', NULL, 'غذای خشک سانی پت', 'غذای خشک سانی پت مناسب سگ بالغ نژاد بزرگ', 'غذای خشک سانی پت,,سگ بالغ', NULL, NULL, 4, 4, '[\"2\", \"3\"]', NULL, 'active', 'active', 'yes', 25, 12, 'instock', 0, 0, 0, 1000, 'active', 68, '2026-07-18 09:20:30', '2026-08-05 01:52:41'),
(5, 'غذای خشک سگ سلبن Large Junior', NULL, 'PET.260728', 'غذای-خشک-سگ-سلبن-Large-Junior', NULL, '<h2><strong>معرفی غذای خشک سانی پت مناسب سگ بالغ نژاد بزرگ</strong></h2>\r\n\r\n<p>&bull;&nbsp;مناسب برای سگ بالغ نژاد بزرگ<br />\r\n&bull;&nbsp;دارای ترکیب متعادلی از مواد معدنی جهت حفاظت از سیستم ادراری<br />\r\n&bull;&nbsp;کمک به حفظ سیستم ایمنی<br />\r\n&bull;&nbsp;کاهش تشکیل پلاک ها دندانی<br />\r\n&bull;&nbsp;دارای ال کارنتین<br />\r\n&bull;&nbsp;قابلیت هضم بالا<br />\r\n&bull;&nbsp;تقویت سیستم ایمنی بدن<br />\r\n&bull;&nbsp;حاوی مرغ و برنج</p>\r\n', NULL, 'غذای خشک سگ سلبن ', 'غذای خشک سگ سلبن Large Junior', 'غذای خشک سگ سلبن', NULL, NULL, 5, 5, '[\"3\"]', 0, 'inactive', 'pending', 'no', 5, 5, 'instock', 0, 0, 0, 1000, 'active', 1, '2026-07-28 06:18:18', '2026-08-03 02:09:22'),
(8, 'غذای خشک سگ وودوو مدل Puppy وزن 3 کیلوگرم', 'Voodoo Puppy Dry Dog Food – 3 kg', 'PET.2607284894', 'غذای-خشک-سگ-وودوو-مدل-Puppy-وزن-3-کیلوگرم', NULL, '<h1><strong>معرفی محصولات&nbsp;وودوو&nbsp;&nbsp;مدل Puppy</strong></h1>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>سگ ها در سنین 2 تا 6 ماه نیاز فراوانی به پروتئین و مواد مغزی مانند کلسیم و گلوتامین برای رشد عضلانی و ذهنی نیاز دارند همچنین سگ های پاپی معمولا در این سن دارای معده بسیار حساسی می باشد از این جهت باید در انتخاب غذای خشکشان وسواس زیادی خرج بدهید تا هم مشکلی برای سگ محبوبات ایجاد نشود و همچنین تمام نیاز های اساسی سگ با مصرف غذای مناسب و با کیفیت تامین شود . غذای خشک مخصوص توله سگ برند وودو با 38% پروتئین حیوانی مناسب تمام نژاد های کوچک و بزرگ در رده سنی 2 تا 6 ماه می باشد .این محصول تماما از محصولات اورگانیک و پروتئین های حیوانی غیر فرآوری شده استفاده میکند . این محصول تولید شرکت مکمل اصفهان می باشد که سال ها در امر فرموله کردن محصولات شرکت های نامدار در عرصه تولید غذای حیوانات خانگی ، فعالیت عمده داشته است و با ورود به امر تولید مستقیم محصول غذای سگ و گربه با استفاده از دانش و تجربه کافی و داشتن آزمایشگاه و پرسنل مجرب و با تجربه توانسته یک محصول با قیمت مناسب و کیفیت بسیار عالی تولید و در عرصه دوست داران حیوانات خانگی قرار دهد .</p>\r\n\r\n<p>اما این محصول دارایه چه مواد مغزی و چه نوع ویژگی هایی میباشد که به صورت خلاصه در ادامه به آن می پردازیم این محصول از پروتئین حیوانی طیور ، پروتئین گوشت خالص ، ماهی ، برنج ، بلغور جودوسر ، روغن ماهی ، روغن گیاهی ، پروتئین هیدرولیز شده و فیبر و ذرت و گلوتن ذرت و گندم . کلرید سدیم . بایندر ضد قارچ تولید شده است . وجود ال کارنیتین جهت کنترل وزن فیبر طبیعی جهت بهبود عملکرد سیستم گوارش اسید های چرب امگا 3 و 6 جهت کنترل ریزش مو و شفافیت پوست و مو حیوان آنتی اکسیدان جهت ارتقای سطح ایمنی بدن دارای ویتامین های A - D - E - خانواده ویتامین های گروه B دارای ید - فسفر - کلسیم - روی - پری بیوتیک دارای دانه بندی درشت و ترد مناسب برای سگ های با سن 2 تا 6 ماه ( بعد از دوران شیرخوارگی ) کیفیت سوپرپرمیوم 38% پروتئین حیوانی دارای مجوز اداره دامپزشکی و دامپروری</p>\r\n', '<h1><strong>طراحی و کیفیت ساخت قلاده چرمی داگ&zwnj;لاس</strong></h1>\r\n\r\n<p>به عنوان محصولی که مستقیماً با پوست و موی حیوان خانگی شما در تماس است، کیفیت ساخت اهمیت بالایی دارد. داخل بسته&zwnj;بندی این محصول، یک هارنس (قلاده کتفی) به همراه بند متصل&zwnj;شونده (لیش) قرار دارد. این قلاده در سایزهای مختلف تولید شده و وزن آن در سایز مدیوم حدود ۱۵۰ گرم است. قاب این قلاده بافت چرمی جالب توجهی دارد که از ایجاد حساسیت و ریزش مو در ناحیه سینه جلوگیری می&zwnj;کند. لبه&zwnj;های چرم کاملاً پرداخت شده&zwnj;اند تا لبه تیزی وجود نداشته باشد.</p>\r\n\r\n<p>قفل&zwnj;های سگکی این مدل از جنس استیل ضد زنگ هستند و به راحتی با کشش&zwnj;های ناگهانی سگ&zwnj;های پرانرژی (مثل هاسکی یا تریرها) باز نمی&zwnj;شوند. یکی از ویژگی&zwnj;های جذاب این محصول، تنوع رنگی آن (مشکی، قرمز، آبی و سبز) است که رنگ آن به مرور زمان و در اثر نور خورشید تغییر نمی&zwnj;کند.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<h2>تنظیم سایز و راحتی حیوان</h2>\r\n\r\n<p>قلاده&zwnj;های کتفی به دلیل اینکه روی سینه بسته می&zwnj;شوند، فشار را از روی گردن برمی&zwnj;دارند. این موضوع مخصوصاً برای سگ&zwnj;های نژاد کوچک مانند پامرانین، شیتزو و پگ که مستعد مشکلات تنفسی هستند بسیار حیاتی است. روی این قلاده ۵ سوراخ تنظیم سایز وجود دارد که به شما اجازه می&zwnj;دهد آن را دقیقاً فیت تن پت خود کنید تا نه آن&zwnj;قدر گشاد باشد که حیوان فرار کند و نه آن&zwnj;قدر تنگ باشد که به دنده&zwnj;هایش فشار بیاید.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<h2>جمع بندی هاپویی</h2>\r\n\r\n<p>به عنوان یک قلاده کلاسیک و بسیار مقاوم، قلاده چرمی داگ&zwnj;لاس ارزش خرید بالایی دارد. طول عمر بالا، جلوگیری از حساسیت پوستی و یراق&zwnj;آلات ضد زنگ از ویژگی&zwnj;های اصلی این محصول هستند. این قلاده برای پیاده&zwnj;روی&zwnj;های روزانه، آموزش و کنترل حیوان بسیار مناسب است.</p>\r\n', 'غذای خشک سگ وودوو مدل Puppy وزن 3 کیلوگرم', 'غذای خشک سگ وودوو مدل Puppy وزن 3 کیلوگرم', 'غذای خشک,,وودوو', NULL, NULL, 7, 4, '[\"2\", \"3\"]', 0, 'inactive', 'pending', 'yes', 30, 15, 'instock', 0, 0, 0, 1000, 'active', 35, '2026-07-28 10:18:08', '2026-08-05 14:52:24'),
(9, 'غلات پرندگان', 'Bird grain', 'PET.2608064105', 'غلات-پرندگان', NULL, '<p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.</p>\r\n', '<p>لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه روزنامه و مجله در ستون و سطرآنچنان که لازم است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی اساسا مورد استفاده قرار گیرد.</p>\r\n', 'غلات پرندگان', 'غلات پرندگان', 'غلات پرندگان', NULL, NULL, 6, 17, '[\"3\"]', 0, 'active', 'pending', 'no', 20, 10, 'instock', 0, 0, 0, 1000, 'active', 0, '2026-08-06 01:46:57', '2026-08-06 01:51:51');

-- --------------------------------------------------------

--
-- Table structure for table `product_attributes`
--

DROP TABLE IF EXISTS `product_attributes`;
CREATE TABLE IF NOT EXISTS `product_attributes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `attribute_id` bigint UNSIGNED NOT NULL,
  `attribute_item_id` bigint UNSIGNED NOT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pa_unique` (`product_id`,`attribute_id`,`attribute_item_id`),
  KEY `product_attributes_attribute_id_foreign` (`attribute_id`),
  KEY `product_attributes_attribute_item_id_foreign` (`attribute_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_attributes`
--

INSERT INTO `product_attributes` (`id`, `product_id`, `attribute_id`, `attribute_item_id`, `status`, `created_at`, `updated_at`) VALUES
(2, 4, 4, 5, 'active', '2026-07-19 08:27:04', '2026-07-19 08:27:04'),
(3, 5, 2, 1, 'active', '2026-07-28 08:17:15', '2026-07-28 08:17:46'),
(4, 5, 7, 16, 'active', '2026-07-28 08:17:24', '2026-07-28 08:18:00'),
(5, 5, 4, 6, 'active', '2026-07-28 08:17:35', '2026-07-28 08:17:53'),
(6, 4, 2, 2, 'active', '2026-07-28 08:25:25', '2026-07-28 08:25:25'),
(7, 4, 7, 17, 'active', '2026-07-28 08:25:42', '2026-07-28 08:25:42'),
(8, 8, 2, 2, 'active', '2026-07-28 10:18:40', '2026-07-28 10:18:40'),
(9, 8, 4, 6, 'active', '2026-07-28 10:18:54', '2026-07-28 10:18:54'),
(10, 8, 7, 17, 'active', '2026-07-28 10:19:05', '2026-07-28 10:19:05');

-- --------------------------------------------------------

--
-- Table structure for table `product_comments`
--

DROP TABLE IF EXISTS `product_comments`;
CREATE TABLE IF NOT EXISTS `product_comments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` tinyint UNSIGNED DEFAULT '0',
  `recommend` enum('yes','no','neutral') COLLATE utf8mb4_unicode_ci DEFAULT 'neutral',
  `status_comment` enum('pending','visible-product','visible-site') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `status` enum('active','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_comments_product_id_foreign` (`product_id`),
  KEY `product_comments_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_comments`
--

INSERT INTO `product_comments` (`id`, `product_id`, `user_id`, `name`, `comment`, `title`, `email`, `rating`, `recommend`, `status_comment`, `status`, `created_at`, `updated_at`) VALUES
(3, 4, 1, 'developer', 'من این غذای خشک رو برای سگ شیتزوم (سایز اسمال) خریدم. خیلی مقوی و پروتیینش بالاست', 'کیفیت خوب ', 'developer@gmail.com', 4, 'yes', 'pending', 'active', '2026-07-30 04:05:24', '2026-07-30 04:05:24'),
(5, 4, 6, 'زهره اسلامی', 'بدک نبود من از محصولات دیگه استفاده نکردم', 'کیفیت متوسط', 'zohreheslami99@gmail.com', 2, 'neutral', 'pending', 'active', '2026-07-30 04:46:40', '2026-07-30 04:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `product_comment_reactions`
--

DROP TABLE IF EXISTS `product_comment_reactions`;
CREATE TABLE IF NOT EXISTS `product_comment_reactions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `comment_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` enum('like','dislike') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_comment_reactions_comment_id_user_id_unique` (`comment_id`,`user_id`),
  KEY `product_comment_reactions_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_discounts`
--

DROP TABLE IF EXISTS `product_discounts`;
CREATE TABLE IF NOT EXISTS `product_discounts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `type` enum('percent','fixed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` bigint UNSIGNED NOT NULL,
  `start_at` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_discounts_product_id_foreign` (`product_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_questions`
--

DROP TABLE IF EXISTS `product_questions`;
CREATE TABLE IF NOT EXISTS `product_questions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','pending','reject') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_questions_product_id_foreign` (`product_id`),
  KEY `product_questions_user_id_foreign` (`user_id`),
  KEY `product_questions_parent_id_foreign` (`parent_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_questions`
--

INSERT INTO `product_questions` (`id`, `product_id`, `user_id`, `parent_id`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 6, NULL, 'سلام، این غذا برای توله سگ پامرانین دو ماهه سنگین نیست؟\r\n\r\n', 'active', '2026-07-30 05:21:16', '2026-07-30 05:21:16'),
(2, 4, 1, 1, 'هیچ ایرادی ندار شما با خیال راحت می توانید خرید کنید', 'active', '2026-07-30 08:24:23', '2026-07-30 08:24:23');

-- --------------------------------------------------------

--
-- Table structure for table `product_specs`
--

DROP TABLE IF EXISTS `product_specs`;
CREATE TABLE IF NOT EXISTS `product_specs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `prouduct_id` bigint UNSIGNED NOT NULL,
  `group_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_specs_prouduct_id_foreign` (`prouduct_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_tags`
--

DROP TABLE IF EXISTS `product_tags`;
CREATE TABLE IF NOT EXISTS `product_tags` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attribute_id` int UNSIGNED DEFAULT NULL,
  `attribute_item_id` int UNSIGNED DEFAULT NULL,
  `price` int NOT NULL,
  `vip_price` int DEFAULT '0',
  `sku` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` bigint UNSIGNED NOT NULL DEFAULT '0',
  `low_stock_limit` bigint UNSIGNED NOT NULL DEFAULT '5',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variants_sku_unique` (`sku`),
  KEY `product_variants_product_id_foreign` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `title`, `value`, `attribute_id`, `attribute_item_id`, `price`, `vip_price`, `sku`, `stock`, `low_stock_limit`, `status`, `created_at`, `updated_at`) VALUES
(23, 2, 'سایز', 'اسمال (S) - مناسب گربه و سگ نژاد کوچک', 2, 1, 1400, 1260, 'SKU-XI9NODGM', 10, 5, 'active', '2026-07-23 08:01:48', '2026-07-28 10:48:36'),
(19, 4, 'سایز', 'اسمال (S) - مناسب گربه و سگ نژاد کوچک', 2, 4, 2000, 1700, 'SKU-LHSJMPFV', 15, 5, 'active', '2026-07-23 02:05:57', '2026-07-28 10:48:10'),
(21, 4, 'سایز', 'مدیوم (M) - مناسب سگ‌های تا ۱۰ کیلو', 2, 2, 1000, 900, 'SKU-KOTBAPQU', 5, 5, 'active', '2026-07-23 02:05:57', '2026-07-28 10:48:10'),
(22, 4, 'سایز', 'لارج (L) - مناسب سگ‌های تا ۲۰ کیلو', 2, 1, 14500, 0, 'SKU-Z3HKGFEA', 5, 2, 'active', '2026-07-23 02:30:06', '2026-07-28 10:48:10'),
(24, 2, 'سایز', 'مدیوم (M) - مناسب سگ‌های تا ۱۰ کیلو', 2, 4, 1000, 0, 'SKU-00NUOETC', 10, 5, 'active', '2026-07-23 08:01:48', '2026-07-28 10:48:36'),
(25, 2, 'سایز', 'لارج (L) - مناسب سگ‌های تا ۲۰ کیلو', 2, 2, 2000, 0, 'SKU-NUXXSVLB', 10, 5, 'active', '2026-07-23 08:01:48', '2026-07-28 10:48:36'),
(26, 5, 'سایز', 'اسمال (S) - مناسب گربه و سگ نژاد کوچک', 2, 1, 2000, 0, 'SKU-FQV6E5IV', 5, 5, 'active', '2026-07-28 09:48:26', '2026-07-28 14:16:29'),
(30, 8, 'سایز', 'مدیوم (M) - مناسب سگ‌های تا ۱۰ کیلو', NULL, NULL, 799000, 0, 'SKU-DFYTWBG7', 10, 5, 'active', '2026-07-28 13:48:10', '2026-07-28 13:48:10'),
(29, 8, 'سایز', 'اسمال (S) - مناسب گربه و سگ نژاد کوچک', NULL, NULL, 899000, 0, 'SKU-ERURFDXS', 10, 5, 'active', '2026-07-28 13:48:10', '2026-07-28 13:48:10'),
(31, 8, 'سایز', 'لارج (L) - مناسب سگ‌های تا ۲۰ کیلو', NULL, NULL, 599000, 0, 'SKU-V6YNRPI8', 10, 5, 'active', '2026-07-28 13:48:10', '2026-07-28 13:48:10'),
(32, 9, 'حجم', '500 گرمی', NULL, NULL, 1500, 1000, 'SKU-W4MFLJAE', 10, 5, 'active', '2026-08-06 05:16:58', '2026-08-06 05:16:58'),
(33, 9, 'حجم', '1 کیلویی', NULL, NULL, 2000, 0, 'SKU-0E7Q4HK6', 10, 5, 'active', '2026-08-06 05:16:58', '2026-08-06 05:16:58');

-- --------------------------------------------------------

--
-- Table structure for table `product_variant_prices`
--

DROP TABLE IF EXISTS `product_variant_prices`;
CREATE TABLE IF NOT EXISTS `product_variant_prices` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `provinces`
--

DROP TABLE IF EXISTS `provinces`;
CREATE TABLE IF NOT EXISTS `provinces` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `provinces_name_unique` (`name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `provinces`
--

INSERT INTO `provinces` (`id`, `name`) VALUES
(1, 'آذربایجان شرقی'),
(2, 'آذربایجان غربی'),
(3, 'اردبیل'),
(4, 'اصفهان'),
(5, 'البرز'),
(6, 'ایلام'),
(7, 'بوشهر'),
(8, 'تهران'),
(9, 'چهارمحال و بختیاری'),
(10, 'خراسان جنوبی'),
(11, 'خراسان رضوی'),
(12, 'خراسان شمالی'),
(13, 'خوزستان'),
(14, 'زنجان'),
(15, 'سمنان'),
(16, 'سیستان و بلوچستان'),
(17, 'فارس'),
(18, 'قزوین'),
(19, 'قم'),
(20, 'کردستان'),
(21, 'کرمان'),
(22, 'کرمانشاه'),
(23, 'کهگیلویه و بویراحمد'),
(24, 'گلستان'),
(25, 'گیلان'),
(26, 'لرستان'),
(27, 'مازندران'),
(28, 'مرکزی'),
(29, 'هرمزگان'),
(30, 'همدان'),
(31, 'یزد');

-- --------------------------------------------------------

--
-- Table structure for table `redirects`
--

DROP TABLE IF EXISTS `redirects`;
CREATE TABLE IF NOT EXISTS `redirects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `from` text COLLATE utf8mb3_persian_ci,
  `to` text COLLATE utf8mb3_persian_ci,
  `type` enum('410','301','302','404') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT '410',
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `groups` enum('yes','no') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'no',
  `user_id_create` int DEFAULT NULL,
  `user_id_edit` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `guard_name` varchar(191) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `user_id` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `title`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'developer', 'web', 'برنامه نویس', 1, NULL, NULL),
(2, 'admin', 'web', 'مدیر', 1, NULL, '2022-10-27 15:16:48'),
(27, 'admin_content', 'web', 'مدیر محتوا', 1, '2022-11-10 18:14:07', '2022-11-10 18:14:07'),
(30, 'user', 'web', 'کاربران', 1, '2026-07-20 04:28:00', '2026-07-20 04:28:00');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(5, 1),
(6, 1),
(7, 1),
(9, 1),
(10, 1),
(11, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(18, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1),
(87, 1),
(88, 1),
(89, 1),
(90, 1),
(91, 1),
(92, 1),
(93, 1),
(94, 1),
(118, 1),
(119, 1),
(140, 1),
(141, 1),
(142, 1),
(143, 1),
(144, 1),
(145, 1),
(146, 1),
(147, 1),
(148, 1),
(149, 1),
(150, 1),
(151, 1),
(152, 1),
(153, 1),
(154, 1),
(155, 1),
(156, 1),
(157, 1),
(158, 1),
(159, 1),
(160, 1),
(161, 1),
(162, 1),
(163, 1),
(164, 1),
(165, 1),
(166, 1),
(167, 1),
(168, 1),
(169, 1),
(170, 1),
(171, 1),
(172, 1),
(173, 1),
(174, 1),
(175, 1),
(176, 1),
(177, 1),
(178, 1),
(179, 1),
(180, 1),
(181, 1),
(182, 1),
(183, 1),
(184, 1),
(185, 1),
(186, 1),
(187, 1),
(188, 1),
(189, 1),
(190, 1),
(191, 1),
(192, 1),
(193, 1),
(194, 1),
(195, 1),
(196, 1),
(197, 1),
(198, 1),
(199, 1),
(200, 1),
(201, 1),
(202, 1),
(203, 1),
(204, 1),
(205, 1),
(206, 1),
(207, 1),
(208, 1),
(209, 1),
(210, 1),
(211, 1),
(212, 1),
(213, 1),
(214, 1),
(215, 1),
(216, 1),
(217, 1),
(222, 1),
(223, 1),
(224, 1),
(225, 1),
(226, 1),
(227, 1),
(228, 1),
(229, 1),
(231, 1),
(232, 1),
(233, 1),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(18, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(70, 2),
(71, 2),
(72, 2),
(73, 2),
(74, 2),
(91, 2),
(92, 2),
(93, 2),
(94, 2),
(140, 2),
(142, 2),
(144, 2),
(145, 2),
(146, 2),
(147, 2),
(148, 2),
(149, 2),
(150, 2),
(151, 2),
(152, 2),
(153, 2),
(154, 2),
(155, 2),
(156, 2),
(157, 2),
(158, 2),
(159, 2),
(160, 2),
(161, 2),
(164, 2),
(165, 2),
(166, 2),
(167, 2),
(168, 2),
(169, 2),
(170, 2),
(171, 2),
(172, 2),
(173, 2),
(174, 2),
(175, 2),
(176, 2),
(177, 2),
(178, 2),
(179, 2),
(180, 2),
(181, 2),
(182, 2),
(183, 2),
(184, 2),
(185, 2),
(188, 2),
(189, 2),
(190, 2),
(191, 2),
(192, 2),
(193, 2),
(194, 2),
(195, 2),
(196, 2),
(197, 2),
(198, 2),
(199, 2),
(200, 2),
(201, 2),
(202, 2),
(204, 2),
(206, 2),
(207, 2),
(208, 2),
(209, 2),
(210, 2),
(211, 2),
(212, 2),
(213, 2),
(214, 2),
(215, 2),
(216, 2),
(222, 2),
(223, 2),
(224, 2),
(225, 2),
(226, 2),
(227, 2),
(229, 2),
(231, 2),
(232, 2),
(233, 2),
(18, 27),
(20, 27),
(71, 27),
(72, 27),
(73, 27),
(74, 27),
(140, 27),
(206, 27),
(207, 27),
(208, 27),
(209, 27),
(210, 27),
(211, 27),
(212, 27),
(213, 27),
(214, 27),
(215, 27),
(216, 27),
(18, 30),
(20, 30),
(186, 30),
(187, 30);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `text` text COLLATE utf8mb3_persian_ci,
  `status` enum('active','pending') COLLATE utf8mb3_persian_ci DEFAULT 'active',
  `sort` int DEFAULT '1000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_items`
--

DROP TABLE IF EXISTS `service_items`;
CREATE TABLE IF NOT EXISTS `service_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_product_id` bigint UNSIGNED NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_items_service_product_id_foreign` (`service_product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_items`
--

INSERT INTO `service_items` (`id`, `service_product_id`, `value`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, '18 ماهه', 'active', '2026-07-29 06:08:08', '2026-07-29 06:08:08'),
(2, 8, '24 ماهه', 'pending', '2026-07-29 06:08:28', '2026-07-29 06:19:29'),
(3, 8, '12 ماهه', 'active', '2026-07-29 06:19:18', '2026-07-29 06:19:18');

-- --------------------------------------------------------

--
-- Table structure for table `service_products`
--

DROP TABLE IF EXISTS `service_products`;
CREATE TABLE IF NOT EXISTS `service_products` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('none','price','month','text') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_products`
--

INSERT INTO `service_products` (`id`, `title`, `type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'هفت روز ضمانت بازگشت', 'none', 'active', '2026-07-27 06:16:44', '2026-07-27 06:16:44'),
(2, 'تضمین اصالت کالا', 'none', 'active', '2026-07-27 06:32:51', '2026-07-27 06:32:51'),
(3, 'پرداخت امن و آسان', 'none', 'active', '2026-07-27 06:33:15', '2026-07-27 06:33:15'),
(4, 'مشاوره تخصصی پت', 'none', 'active', '2026-07-27 06:33:41', '2026-07-27 06:33:41'),
(5, 'ارسال سریع هاپویی', 'none', 'active', '2026-07-27 06:33:58', '2026-07-27 06:37:57'),
(8, 'گارانتی', 'month', 'active', '2026-07-28 11:22:20', '2026-07-28 11:22:20'),
(7, 'بیمه', 'price', 'active', '2026-07-28 11:22:01', '2026-07-28 11:22:01'),
(9, 'مرجوعی کالا', 'text', 'active', '2026-07-28 11:30:44', '2026-07-28 11:30:44'),
(10, 'تضمین اصالت و کیفیت', 'text', 'active', '2026-07-28 11:31:07', '2026-07-28 11:31:07'),
(11, 'سایر', 'text', 'active', '2026-07-28 11:31:24', '2026-07-28 11:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `service_product_items`
--

DROP TABLE IF EXISTS `service_product_items`;
CREATE TABLE IF NOT EXISTS `service_product_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `prouduct_id` bigint UNSIGNED NOT NULL,
  `service_product_id` bigint UNSIGNED NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `service_product_item_id` int DEFAULT NULL,
  `status` enum('active','pending') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_product_items_prouduct_id_foreign` (`prouduct_id`),
  KEY `service_product_items_service_product_id_foreign` (`service_product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_product_items`
--

INSERT INTO `service_product_items` (`id`, `prouduct_id`, `service_product_id`, `value`, `service_product_item_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, 9, ' امکان مرجوعی این کالا با دلیل \"انصراف از خرید\" تنها در صورتی مقدور است که پلمب کالا باز نشده باشد (به دلیل رعایت مسائل بهداشتی حیوانات).', NULL, 'active', '2026-07-29 04:30:32', '2026-07-29 04:30:32'),
(2, 8, 10, ' تضمین اصالت کالا و کیفیت چرم طبیعی. در صورت وجود هرگونه مشکل فیزیکی در یراق‌آلات، تا ۷ روز قابل تعویض می‌باشد.', NULL, 'active', '2026-07-29 04:31:21', '2026-07-29 05:07:13'),
(3, 8, 7, '25000', NULL, 'active', '2026-07-29 04:31:43', '2026-07-29 07:33:38'),
(5, 8, 8, NULL, 3, 'active', '2026-07-29 07:16:39', '2026-07-29 09:55:46');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `header_messages` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `keywords` mediumtext COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `title`, `text`, `description`, `header_messages`, `keywords`, `created_at`, `updated_at`) VALUES
(1, 'هاپولند', '<h1><strong>راهنمای خرید ملزومات پت در هاپو لند</strong></h1>\r\n\r\n<p><br />\r\nاگر به دنبال تهیه بهترین ملزومات برای حیوان خانگی خود هستید، هاپو لند به&zwnj;عنوان یکی از کامل&zwnj;ترین پت&zwnj;شاپ&zwnj;های آنلاین در کنار شماست. انتخاب غذای مناسب، اسباب&zwnj;بازی&zwnj;های ایمن و لوازم بهداشتی استاندارد، تاثیر مستقیمی بر سلامت و طول عمر پت دلبند شما دارد. ما در اینجا تنوع بی&zwnj;نظیری از برندهای جهانی و معتبر مانند رویال کنین، رفلکس و جوسرا را فراهم کرده&zwnj;ایم تا به راحتی بر اساس نژاد، سن و حساسیت&zwnj;های فرشته کوچک خود بهترین انتخاب را داشته باشید.</p>\r\n\r\n<p>علاوه بر غذا، انواع باکس حمل مسافرتی، قلاده&zwnj;های استاندارد، جای خواب&zwnj;های راحت و مکمل&zwnj;های تقویتی نیز با تضمین اصالت کالا در این دسته&zwnj;بندی ارائه می&zwnj;شود. با خرید از هاپو لند، خیالتان از بابت کیفیت، تاریخ انقضای محصولات و بسته&zwnj;بندی کاملاً بهداشتی راحت خواهد بود و فرشته&zwnj;های پشمالوی شما همیشه شاد و سالم می&zwnj;مانند. تیم پشتیبانی ما همواره آماده مشاوره دادن به شماست.</p>\r\n\r\n<p>&nbsp;</p>\r\n', 'هاپولند', 'هاپو لند، جامع‌ترین پت‌شاپ ایران 🐾\r\nارسال رایگان سفارش‌های بالای یک میلیون تومان 🚚\r\nتضمین اصالت و سلامت تمامی کالاها ✅', 'هاپولند', '2022-10-13 06:08:24', '2026-08-05 01:16:28');

-- --------------------------------------------------------

--
-- Table structure for table `site_words`
--

DROP TABLE IF EXISTS `site_words`;
CREATE TABLE IF NOT EXISTS `site_words` (
  `id` int NOT NULL AUTO_INCREMENT,
  `slug` varchar(200) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `word` text COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=204 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `site_words`
--

INSERT INTO `site_words` (`id`, `slug`, `word`, `created_at`, `updated_at`) VALUES
(1, 'welcome', 'به ادیب خوش آمدید.', '2022-11-02 14:50:41', '2024-07-28 12:26:34'),
(2, 'home', 'خانه', '2022-11-02 14:54:03', '2024-07-28 11:54:19'),
(3, 'blog', 'وبلاگ', '2022-11-02 15:00:41', '2024-07-28 11:39:56'),
(5, 'about', 'درباره ما', '2022-11-02 15:02:09', '2024-07-28 11:36:09'),
(6, 'contact', 'ما خوشحال میشویم که با شما ارتباط داشته باشیم.', '2022-11-02 15:02:20', '2024-07-29 12:36:43'),
(8, 'articles', 'مقالات', '2022-11-02 15:03:03', '2024-07-28 11:39:38'),
(9, 'social', 'شبکه های اجتماعی', '2022-11-02 15:05:01', '2024-07-28 12:19:05'),
(10, 'quick-access', 'دسترسی سریع', '2022-11-02 15:06:00', '2024-07-28 11:59:40'),
(11, 'follow', 'دنبال کردن', '2022-11-02 15:09:42', '2024-07-28 12:18:17'),
(12, 'more', 'بیشتر', '2022-11-02 15:12:57', '2024-07-28 12:04:33'),
(21, 'our-service', 'خدمات ما', '2022-11-02 15:18:51', '2024-07-28 12:17:37'),
(23, 'recent-blog', 'وبلاگ های اخیر', '2022-11-02 15:20:37', '2024-07-28 11:40:48'),
(24, 'last-blog', 'آخرین اخبار و مقالات', '2022-11-02 15:20:48', '2024-07-28 11:41:24'),
(65, 'address', 'آدرس', '2022-11-02 16:08:43', '2024-07-28 11:37:42'),
(67, 'name', 'نام', '2022-11-02 16:09:29', '2024-07-28 12:04:57'),
(68, 'email', 'ایمیل', '2022-11-02 16:09:44', '2024-07-28 11:48:15'),
(69, 'phone', 'شماره تماس', '2022-11-02 16:15:11', '2024-07-28 12:06:42'),
(70, 'issue', 'موضوع', '2022-11-02 16:15:29', '2024-07-28 12:19:40'),
(71, 'msg-text', 'متن پیام', '2022-11-02 16:15:44', '2024-07-28 12:00:24'),
(72, 'submit-form', 'ارسال فرم', '2022-11-02 16:16:07', '2024-07-28 11:41:54'),
(74, 'news', 'اخبار', '2022-11-02 16:19:19', '2024-07-28 12:05:21'),
(76, 'most-visited', 'بیشترین بازدید', '2022-11-02 16:20:07', '2024-07-28 12:24:24'),
(77, 'keywords', 'کلمات کلیدی', '2022-11-02 16:20:41', '2024-07-28 12:23:04'),
(78, 'msg-err-form', 'خطا در ارسال فرم.', '2022-11-02 16:47:14', '2024-07-28 11:51:34'),
(79, 'msg-success-form', 'فرم با موفقیت ارسال شد.', '2022-11-02 16:47:31', '2024-07-28 12:20:19'),
(80, 'msg-error', 'خطایی رخ داد', '2022-11-02 16:48:17', '2024-07-28 11:50:00'),
(82, 'req-required', 'این فیلد الزامی است', '2022-11-02 21:58:22', '2024-07-28 12:10:44'),
(83, 'req-remote', 'لطفا این بخش را اصلاح کنید.', '2022-11-02 21:59:32', '2024-07-28 12:15:44'),
(84, 'req-email', 'لطفا یک آدرس ایمیل معتبر وارد کنید.', '2022-11-02 22:00:34', '2024-07-28 11:57:03'),
(85, 'req-date', 'لطفا یک تاریخ معتبر وارد کنید.', '2022-11-02 22:02:29', '2024-07-28 11:56:03'),
(86, 'req-url', 'لطفاً یک آدرس وب معتبر وارد کنید.', '2022-11-02 22:02:30', '2024-07-28 12:25:41'),
(87, 'rqq-number', 'لطفا یک شماره معتبر وارد کنید.', '2022-11-02 22:04:36', '2024-07-28 12:06:00'),
(88, 'req-date-iso', 'لطفا یک تاریخ معتبر (ISO) وارد کنید.', '2022-11-02 22:04:40', '2024-07-28 11:56:15'),
(89, 'req-credit-card', 'لطفا یک شماره کارت اعتباری معتبر وارد کنید.', '2022-11-02 22:06:41', '2024-07-28 11:55:52'),
(90, 'req-digits', 'لطفا فقط اعداد را وارد کنید.', '2022-11-02 22:06:42', '2024-07-28 11:56:31'),
(91, 'req-equal-to', 'لطفا مجددا همان مقدار را وارد کنید.', '2022-11-02 22:08:42', '2024-07-28 11:57:11'),
(92, 'req-accept', 'لطفاً مقداری با پسوند معتبر وارد کنید', '2022-11-02 22:08:42', '2024-07-28 11:55:37'),
(93, 'req-min-length', 'لطفا کمتر از کاراکتر وارد نکنید.', '2022-11-02 22:11:27', '2024-07-28 12:01:54'),
(94, 'req-max-length', 'لطفا بیش از کاراکتر وارد نکنید.', '2022-11-02 22:11:29', '2024-07-28 11:59:01'),
(95, 'req-range', 'یک مقدار بین وارد کنید.', '2022-11-02 22:13:56', '2024-07-28 12:09:33'),
(96, 'req-rang-elength', 'لطفاً یک مقدار بین کاراکترها وارد کنید.', '2022-11-02 22:13:57', '2024-07-28 12:10:04'),
(97, 'req-max', 'لطفاً مقداری کمتر یا مساوی وارد کنید', '2022-11-02 22:16:11', '2024-07-28 11:55:21'),
(98, 'req-min', 'لطفاً مقداری بزرگتر یا مساوی وارد کنید', '2022-11-02 22:16:11', '2024-07-28 12:01:02'),
(99, 'rules', 'قوانین', '2022-11-04 21:41:37', '2024-07-28 12:11:02'),
(101, 'terms-conditions', 'قوانین و مقررات', '2022-11-04 22:56:20', '2024-07-28 11:44:11'),
(102, 'faq', 'سوالات متداول', '2022-11-04 22:57:29', '2024-07-28 11:52:24'),
(105, 'successful', 'موفق', '2022-11-08 21:25:40', '2024-07-28 12:21:38'),
(106, 'unsuccessful', 'ناموفق', '2022-11-08 21:25:49', '2024-07-28 11:45:48'),
(107, 'gallery', 'گالری', '2022-11-11 18:21:43', '2024-07-28 11:52:45'),
(131, 'msg-err-date', 'خطایی در تنظیم تاریخ رخ داده.', '2022-11-16 22:30:29', '2024-07-28 11:50:55'),
(134, 'msg-success-register', 'ثبت نام با موفقیت انجام شد.', '2022-11-19 15:05:47', '2024-07-28 12:22:27'),
(158, 'msg-success-form-contact', 'ارسال فرم با موفقیت انجام شد، منتظر تماس همکاران ما باشید.', '2022-12-09 11:14:54', '2024-07-28 12:21:13'),
(162, 'captcha', 'کد امنیتی', '2022-12-16 14:11:30', '2024-07-28 11:42:31'),
(163, 'captcha-err', 'کد امنیتی اشتباه است', '2022-12-16 14:14:31', '2024-07-28 11:49:30'),
(174, 'username', 'نام کاربری', '2023-01-27 16:11:05', '2024-07-28 12:25:56'),
(175, 'password', 'رمز عبور', '2023-01-27 16:11:51', '2024-07-28 12:06:18'),
(176, 'login', 'ورود', '2023-01-27 16:12:30', '2024-07-28 11:42:16'),
(179, 'products-new', 'محصولات جدید', '2023-05-31 11:12:03', '2024-07-28 12:08:11'),
(180, 'product', 'محصول', '2023-05-31 11:17:34', '2024-07-28 12:07:27'),
(182, 'all', 'همه', '2023-05-31 13:14:25', '2024-07-28 11:38:54'),
(183, 'products', 'محصولات', '2023-05-31 13:25:52', '2024-07-28 12:07:47'),
(184, 'category', 'دسته بندی', '2023-05-31 13:26:33', '2024-07-28 11:42:52'),
(188, 'service', 'خدمات', '2024-07-08 13:42:47', '2024-07-28 12:16:44'),
(192, 'index', 'صفحه اصلی', '2024-07-08 13:43:52', '2024-07-28 11:54:36'),
(198, 'footer-company', ' تمامی حقوق مادی و معنوی این سایت متعلق به', '2026-07-23 08:11:41', '2026-07-23 08:14:29'),
(199, 'footer-adib-1', 'طراحی و توسعه با ادیب گستر عصر نوین', '2026-07-23 08:12:25', '2026-07-23 08:19:33'),
(200, 'footer-adib-2', 'http://adib-it.com', '2026-07-23 08:12:55', '2026-07-23 08:21:08'),
(201, 'footer-company1', 'پت‌شاپ هاپو لند', '2026-07-23 08:15:07', '2026-07-23 08:15:07'),
(202, 'footer-company2', ' می‌باشد.', '2026-07-23 08:17:01', '2026-07-23 08:17:01'),
(203, 'already-reviewed', 'شما قبلاً برای این محصول نظر ثبت کرده‌اید.', '2026-07-30 02:41:42', '2026-07-30 02:41:42');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

DROP TABLE IF EXISTS `sliders`;
CREATE TABLE IF NOT EXISTS `sliders` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title1` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title2` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci,
  `link` text COLLATE utf8mb4_unicode_ci,
  `sort` int DEFAULT '1000',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title1`, `title2`, `text`, `link`, `sort`, `status`, `created_at`, `updated_at`) VALUES
(5, 'slider3', 'slider3', NULL, NULL, 3, 'active', '2026-07-21 09:48:19', '2026-07-21 09:48:19'),
(2, 'slider2', 'slider2', NULL, NULL, 2, 'active', '2026-07-21 09:42:06', '2026-07-21 09:47:55'),
(4, 'slider1', 'slider1', NULL, NULL, 1, 'active', '2026-07-21 09:46:17', '2026-07-21 09:46:17');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
CREATE TABLE IF NOT EXISTS `tags` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort` int DEFAULT '1000',
  `status` enum('active','pending') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `title`, `description`, `slug`, `sort`, `status`, `created_at`, `updated_at`) VALUES
(4, 'غذای کنسروی', NULL, 'conserv-food', 3, 'active', '2026-07-09 09:56:11', '2026-07-21 09:33:47'),
(3, 'خرید محصولات غذایی حیوانات', NULL, 'خرید-محصولات-غذایی-حیوانات', 2, 'active', '2026-07-09 06:51:19', '2026-07-09 09:56:28'),
(5, 'غذای خشک گربه', NULL, 'dry-cat-food', 1000, 'active', '2026-07-23 04:29:46', '2026-07-23 04:29:46'),
(2, 'غذای خشک سگ', NULL, 'غذای-خشک-سگ', 1, 'active', '2026-07-09 03:16:22', '2026-07-09 09:56:21');

-- --------------------------------------------------------

--
-- Table structure for table `uploads`
--

DROP TABLE IF EXISTS `uploads`;
CREATE TABLE IF NOT EXISTS `uploads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `file` text COLLATE utf8mb3_persian_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `upload_robots`
--

DROP TABLE IF EXISTS `upload_robots`;
CREATE TABLE IF NOT EXISTS `upload_robots` (
  `id` int NOT NULL AUTO_INCREMENT,
  `file` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `upload_robots`
--

INSERT INTO `upload_robots` (`id`, `file`, `created_at`, `updated_at`) VALUES
(1, 'robots.txt', '2024-07-06 09:58:13', '2024-07-06 09:58:13');

-- --------------------------------------------------------

--
-- Table structure for table `upload_sitemaps`
--

DROP TABLE IF EXISTS `upload_sitemaps`;
CREATE TABLE IF NOT EXISTS `upload_sitemaps` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `file` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `upload_sitemaps`
--

INSERT INTO `upload_sitemaps` (`id`, `title`, `file`, `created_at`, `updated_at`) VALUES
(3, 'sitemap', 'sitemap.xml', '2024-07-06 11:49:33', '2024-07-06 11:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `mobile` varchar(20) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb3_persian_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `status` enum('active','blocked') COLLATE utf8mb3_persian_ci NOT NULL DEFAULT 'active',
  `info_blocked` text COLLATE utf8mb3_persian_ci,
  `customer_id` varchar(100) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `access_code` varchar(250) COLLATE utf8mb3_persian_ci DEFAULT NULL,
  `info` longtext COLLATE utf8mb3_persian_ci,
  `province_id` int DEFAULT NULL,
  `city_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_persian_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `mobile`, `password`, `remember_token`, `status`, `info_blocked`, `customer_id`, `access_code`, `info`, `province_id`, `city_id`, `created_at`, `updated_at`) VALUES
(1, 'برنامه نویس ادیب', 'developer_1402', 'developer99@gmail.com', '091211111111', '$2y$12$w1kjH0WTEzspRiD7B/YTVuhLPYGS24.NSF1KvIXuxnNqDeUj48gdS', NULL, 'active', '3', NULL, NULL, NULL, 17, 804, NULL, '2026-08-06 01:41:21'),
(2, 'admin', 'admin_1402', NULL, NULL, '$2y$12$ELdBJvSswvN7FYh5.xSTa.NTJ8EkAw/3fee8Qt6Ipc3hE7y6nPxMu', NULL, 'active', 'شده دیگه', '11x282078', NULL, NULL, NULL, NULL, NULL, '2026-08-01 04:09:40'),
(3, 'admin2', 'admin_content', NULL, NULL, '$2y$10$DU4DCzwqHcAu.wvvboSX6OvNkXdqDByKkSgl18Ed.Do0YEDmpeuMC', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, '2023-05-28 16:20:24', '2023-05-28 16:20:24'),
(6, 'زهره اسلامی', NULL, 'zohreheslami99@gmail.com', NULL, '$2y$12$swgYRcRAKm8aNrKgnbvR.e9fv2620X0wh3NIh6iEYKS0fl29vKJ0a', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-25 08:05:46', '2026-07-25 08:05:46');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE IF NOT EXISTS `wishlists` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `product_variant_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wishlists_user_id_foreign` (`user_id`),
  KEY `wishlists_product_id_foreign` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `product_variant_id`, `created_at`, `updated_at`) VALUES
(22, 6, 2, 25, '2026-08-06 00:50:50', '2026-08-06 00:50:50'),
(21, 6, 8, 29, '2026-08-06 00:50:46', '2026-08-06 00:50:46');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
