<?php
// ============================================================
// Hotel Food Ordering System - Configuration
// Ronald Koech - CT203/109355/22 - Meru University
// ============================================================

// --- Database ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hotel_food_ordering');
define('SITE_NAME', 'Hotel Food Ordering System');
define('CURRENCY', 'KSh');

// --- Auto-detect SITE_URL (works with ANY folder name in XAMPP) ---
if (!defined('SITE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host     = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Find project root: one level above /includes/
    $projectRoot = realpath(__DIR__ . '/..');
    $docRoot     = realpath($_SERVER['DOCUMENT_ROOT']);

    // Convert to forward slashes (Windows safe)
    $projectRoot = str_replace('\\', '/', $projectRoot);
    $docRoot     = str_replace('\\', '/', $docRoot);

    // Sub-path from document root to project root
    $subPath = str_replace($docRoot, '', $projectRoot);
    $subPath = '/' . ltrim($subPath, '/');

    define('SITE_URL', rtrim($protocol . '://' . $host . $subPath, '/'));
}

// --- DB Connection ---
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('<div style="font-family:sans-serif;padding:30px;background:#fee2e2;color:#991b1b;border-radius:8px;margin:20px;">
            <h2>&#9888; Database Connection Failed</h2>
            <p>' . $conn->connect_error . '</p>
            <p><strong>Steps to fix:</strong><br>
            1. Make sure XAMPP MySQL is running<br>
            2. Import <code>database.sql</code> into phpMyAdmin<br>
            3. Check DB credentials in <code>includes/config.php</code></p>
        </div>');
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

// --- Session ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Language ---
if (!isset($_SESSION['lang'])) $_SESSION['lang'] = 'en';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en','sw','fr','de','zh'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

// --- Translations ---
$translations = [
    'en' => [
        'home'=>'Home','menu'=>'Menu','about'=>'About','contact'=>'Contact Us',
        'cart'=>'Cart','track_order'=>'Track Order','profile'=>'Profile',
        'logout'=>'Logout','login'=>'Login','register'=>'Register',
        'admin_panel'=>'Admin Panel','welcome'=>'Welcome',
        'order_now'=>'Order Now','add_to_cart'=>'Add to Cart',
        'place_order'=>'Place Order','my_orders'=>'My Orders',
        'notifications'=>'Notifications','dashboard'=>'Dashboard',
        'browse_menu'=>'Browse Menu & Order Now','explore_categories'=>'Explore Our Popular Categories',
        'featured_items'=>'Featured Menu Items','your_cart'=>'Your Cart',
        'checkout'=>'Checkout','total'=>'Total','subtotal'=>'Subtotal',
        'quantity'=>'Quantity','remove'=>'Remove','empty_cart'=>'Your cart is empty',
        'order_success'=>'Order placed successfully!','special_instructions'=>'Special Instructions',
        'delivery_type'=>'Delivery Type','room_service'=>'Room Service',
        'table_service'=>'Table Service','takeaway'=>'Takeaway',
        'payment_method'=>'Payment Method','cash'=>'Cash',
        'mpesa'=>'M-Pesa','card'=>'Card','room_charge'=>'Room Charge',
        'order_status'=>'Order Status','pending'=>'Pending',
        'confirmed'=>'Confirmed','preparing'=>'Preparing',
        'ready'=>'Ready','delivered'=>'Delivered','cancelled'=>'Cancelled',
        'search'=>'Search','filter'=>'Filter','all_categories'=>'All Categories',
        'available'=>'Available','unavailable'=>'Unavailable',
        'rating'=>'Rating','reviews'=>'Reviews','write_review'=>'Write a Review',
        'full_name'=>'Full Name','email'=>'Email','phone'=>'Phone',
        'password'=>'Password','confirm_password'=>'Confirm Password',
        'room_number'=>'Room Number','save_changes'=>'Save Changes',
        'order_history'=>'Order History','no_orders'=>'No orders yet',
        'estimated_time'=>'Estimated Time','minutes'=>'minutes',
        'tagline'=>'Delicious hotel meals delivered to your table or room in minutes.',
        'tagline2'=>'Fresh, fast, and full of flavor - just the way you like it!',
        'why_choose'=>'Why Choose Us','fast_delivery'=>'Fast Delivery',
        'quality_food'=>'Quality Food','easy_ordering'=>'Easy Ordering',
        'track_realtime'=>'Real-time Tracking','contact_us'=>'Get In Touch',
        'send_message'=>'Send Message','your_message'=>'Your Message',
        'subject'=>'Subject','footer_desc'=>'Premium hotel dining experience delivered to your room or table.',
        'quick_links'=>'Quick Links','follow_us'=>'Follow Us',
        'all_rights'=>'All rights reserved','calories'=>'cal',
        'prep_time'=>'Prep Time','view_details'=>'View Details',
        'back_to_menu'=>'Back to Menu','related_items'=>'You May Also Like',
        'order_number'=>'Order #','order_date'=>'Order Date',
        'language'=>'Language','select_lang'=>'Select Language',
        'manage_orders'=>'Manage Orders','manage_menu'=>'Manage Menu',
        'manage_users'=>'Manage Users','reports'=>'Reports',
        'inventory'=>'Inventory','settings'=>'Settings',
        'total_orders'=>'Total Orders','total_revenue'=>'Total Revenue',
        'active_users'=>'Active Users','today_orders'=>"Today's Orders",
        'approve'=>'Approve','reject'=>'Reject','update_status'=>'Update Status',
        'add_item'=>'Add Item','edit'=>'Edit','delete'=>'Delete',
        'category'=>'Category','price'=>'Price','image'=>'Image',
        'description'=>'Description','status'=>'Status','actions'=>'Actions',
        'add_category'=>'Add Category','low_stock'=>'Low Stock Alert',
        'reorder_level'=>'Reorder Level','current_stock'=>'Current Stock',
    ],
    'sw' => [
        'home'=>'Nyumbani','menu'=>'Menyu','about'=>'Kuhusu','contact'=>'Wasiliana Nasi',
        'cart'=>'Kikapu','track_order'=>'Fuatilia Agizo','profile'=>'Wasifu',
        'logout'=>'Toka','login'=>'Ingia','register'=>'Jisajili',
        'admin_panel'=>'Jopo la Msimamizi','welcome'=>'Karibu',
        'order_now'=>'Agiza Sasa','add_to_cart'=>'Ongeza Kikapuni',
        'place_order'=>'Wasilisha Agizo','my_orders'=>'Maagizo Yangu',
        'notifications'=>'Arifa','dashboard'=>'Dashibodi',
        'browse_menu'=>'Angalia Menyu na Agiza','explore_categories'=>'Chunguza Makundi',
        'featured_items'=>'Vyakula Maarufu','your_cart'=>'Kikapu Chako',
        'checkout'=>'Lipa','total'=>'Jumla','subtotal'=>'Jumla Ndogo',
        'quantity'=>'Idadi','remove'=>'Ondoa','empty_cart'=>'Kikapu chako kipo tupu',
        'order_success'=>'Agizo limepelekwa!','special_instructions'=>'Maelekezo Maalum',
        'delivery_type'=>'Aina ya Uwasilishaji','room_service'=>'Huduma ya Chumba',
        'table_service'=>'Huduma ya Meza','takeaway'=>'Chukua Nenda',
        'payment_method'=>'Njia ya Malipo','cash'=>'Pesa Taslimu',
        'mpesa'=>'M-Pesa','card'=>'Kadi','room_charge'=>'Malipo ya Chumba',
        'order_status'=>'Hali ya Agizo','pending'=>'Inasubiri',
        'confirmed'=>'Imethibitishwa','preparing'=>'Inaandaliwa',
        'ready'=>'Iko Tayari','delivered'=>'Imewasilishwa','cancelled'=>'Imefutwa',
        'search'=>'Tafuta','filter'=>'Chuja','all_categories'=>'Makundi Yote',
        'available'=>'Inapatikana','unavailable'=>'Haipatikani',
        'rating'=>'Ukadiriaji','reviews'=>'Maoni','write_review'=>'Andika Maoni',
        'full_name'=>'Jina Kamili','email'=>'Barua Pepe','phone'=>'Simu',
        'password'=>'Nywila','confirm_password'=>'Thibitisha Nywila',
        'room_number'=>'Nambari ya Chumba','save_changes'=>'Hifadhi Mabadiliko',
        'order_history'=>'Historia ya Maagizo','no_orders'=>'Hakuna maagizo',
        'estimated_time'=>'Muda Uliokadiwa','minutes'=>'dakika',
        'tagline'=>'Milo ya hoteli iliyowasilishwa mezani au chumbani.',
        'tagline2'=>'Safi, ya haraka, na yenye ladha - jinsi unavyopenda!',
        'why_choose'=>'Kwa Nini Tuchague','fast_delivery'=>'Uwasilishaji wa Haraka',
        'quality_food'=>'Chakula Bora','easy_ordering'=>'Kuagiza Kwa Urahisi',
        'track_realtime'=>'Ufuatiliaji wa Wakati Halisi','contact_us'=>'Wasiliana Nasi',
        'send_message'=>'Tuma Ujumbe','your_message'=>'Ujumbe Wako',
        'subject'=>'Mada','footer_desc'=>'Uzoefu wa chakula cha hoteli uliowasilishwa.',
        'quick_links'=>'Viungo vya Haraka','follow_us'=>'Tufuate',
        'all_rights'=>'Haki zote zimehifadhiwa','calories'=>'cal',
        'prep_time'=>'Muda wa Kutayarisha','view_details'=>'Ona Maelezo',
        'back_to_menu'=>'Rudi kwa Menyu','related_items'=>'Unaweza Kupenda Pia',
        'order_number'=>'Agizo #','order_date'=>'Tarehe ya Agizo',
        'language'=>'Lugha','select_lang'=>'Chagua Lugha',
        'manage_orders'=>'Simamia Maagizo','manage_menu'=>'Simamia Menyu',
        'manage_users'=>'Simamia Watumiaji','reports'=>'Ripoti',
        'inventory'=>'Hifadhi','settings'=>'Mipangilio',
        'total_orders'=>'Maagizo Yote','total_revenue'=>'Mapato Yote',
        'active_users'=>'Watumiaji Wanaofanya Kazi','today_orders'=>'Maagizo ya Leo',
        'approve'=>'Idhinisha','reject'=>'Kataa','update_status'=>'Sasisha Hali',
        'add_item'=>'Ongeza Kipande','edit'=>'Hariri','delete'=>'Futa',
        'category'=>'Kundi','price'=>'Bei','image'=>'Picha',
        'description'=>'Maelezo','status'=>'Hali','actions'=>'Vitendo',
        'add_category'=>'Ongeza Kundi','low_stock'=>'Hifadhi Ndogo',
        'reorder_level'=>'Kiwango cha Kuagiza','current_stock'=>'Hifadhi ya Sasa',
    ],
    'fr' => [
        'home'=>'Accueil','menu'=>'Menu','about'=>'A Propos','contact'=>'Contactez-Nous',
        'cart'=>'Panier','track_order'=>'Suivre la Commande','profile'=>'Profil',
        'logout'=>'Deconnexion','login'=>'Connexion','register'=>'S\'inscrire',
        'admin_panel'=>'Panneau Admin','welcome'=>'Bienvenue',
        'order_now'=>'Commander','add_to_cart'=>'Ajouter au Panier',
        'place_order'=>'Passer la Commande','my_orders'=>'Mes Commandes',
        'notifications'=>'Notifications','dashboard'=>'Tableau de Bord',
        'browse_menu'=>'Parcourir et Commander','explore_categories'=>'Nos Categories',
        'featured_items'=>'Articles en Vedette','your_cart'=>'Votre Panier',
        'checkout'=>'Payer','total'=>'Total','subtotal'=>'Sous-total',
        'quantity'=>'Quantite','remove'=>'Supprimer','empty_cart'=>'Votre panier est vide',
        'order_success'=>'Commande passee avec succes!','special_instructions'=>'Instructions Speciales',
        'delivery_type'=>'Type de Livraison','room_service'=>'Service en Chambre',
        'table_service'=>'Service a Table','takeaway'=>'A Emporter',
        'payment_method'=>'Mode de Paiement','cash'=>'Especes',
        'mpesa'=>'M-Pesa','card'=>'Carte','room_charge'=>'Facturer a la Chambre',
        'order_status'=>'Statut de la Commande','pending'=>'En Attente',
        'confirmed'=>'Confirme','preparing'=>'En Preparation',
        'ready'=>'Pret','delivered'=>'Livre','cancelled'=>'Annule',
        'search'=>'Rechercher','filter'=>'Filtrer','all_categories'=>'Toutes Categories',
        'available'=>'Disponible','unavailable'=>'Indisponible',
        'rating'=>'Note','reviews'=>'Avis','write_review'=>'Ecrire un Avis',
        'full_name'=>'Nom Complet','email'=>'E-mail','phone'=>'Telephone',
        'password'=>'Mot de Passe','confirm_password'=>'Confirmer',
        'room_number'=>'Numero de Chambre','save_changes'=>'Sauvegarder',
        'order_history'=>'Historique','no_orders'=>'Aucune commande',
        'estimated_time'=>'Temps Estime','minutes'=>'minutes',
        'tagline'=>'Repas delicieux livres en quelques minutes.',
        'tagline2'=>'Frais, rapide et plein de saveurs!',
        'why_choose'=>'Pourquoi Nous','fast_delivery'=>'Livraison Rapide',
        'quality_food'=>'Qualite','easy_ordering'=>'Commande Facile',
        'track_realtime'=>'Suivi en Temps Reel','contact_us'=>'Nous Contacter',
        'send_message'=>'Envoyer','your_message'=>'Votre Message',
        'subject'=>'Sujet','footer_desc'=>'Experience culinaire premium.',
        'quick_links'=>'Liens Rapides','follow_us'=>'Suivez-Nous',
        'all_rights'=>'Tous droits reserves','calories'=>'cal',
        'prep_time'=>'Temps de Preparation','view_details'=>'Voir Details',
        'back_to_menu'=>'Retour au Menu','related_items'=>'Vous Pourriez Aimer',
        'order_number'=>'Commande #','order_date'=>'Date de Commande',
        'language'=>'Langue','select_lang'=>'Selectionner la Langue',
        'manage_orders'=>'Gerer les Commandes','manage_menu'=>'Gerer le Menu',
        'manage_users'=>'Gerer les Utilisateurs','reports'=>'Rapports',
        'inventory'=>'Inventaire','settings'=>'Parametres',
        'total_orders'=>'Total Commandes','total_revenue'=>'Revenu Total',
        'active_users'=>'Utilisateurs Actifs','today_orders'=>'Commandes Aujourd\'hui',
        'approve'=>'Approuver','reject'=>'Rejeter','update_status'=>'Mettre a Jour',
        'add_item'=>'Ajouter Article','edit'=>'Modifier','delete'=>'Supprimer',
        'category'=>'Categorie','price'=>'Prix','image'=>'Image',
        'description'=>'Description','status'=>'Statut','actions'=>'Actions',
        'add_category'=>'Ajouter Categorie','low_stock'=>'Stock Faible',
        'reorder_level'=>'Niveau de Reapprovisionnement','current_stock'=>'Stock Actuel',
    ],
    'de' => [
        'home'=>'Startseite','menu'=>'Speisekarte','about'=>'Uber Uns','contact'=>'Kontakt',
        'cart'=>'Warenkorb','track_order'=>'Bestellung Verfolgen','profile'=>'Profil',
        'logout'=>'Abmelden','login'=>'Anmelden','register'=>'Registrieren',
        'admin_panel'=>'Admin-Panel','welcome'=>'Willkommen',
        'order_now'=>'Jetzt Bestellen','add_to_cart'=>'In den Warenkorb',
        'place_order'=>'Bestellung Aufgeben','my_orders'=>'Meine Bestellungen',
        'notifications'=>'Benachrichtigungen','dashboard'=>'Dashboard',
        'browse_menu'=>'Menu Durchsuchen','explore_categories'=>'Kategorien Entdecken',
        'featured_items'=>'Empfohlene Gerichte','your_cart'=>'Ihr Warenkorb',
        'checkout'=>'Zur Kasse','total'=>'Gesamt','subtotal'=>'Zwischensumme',
        'quantity'=>'Menge','remove'=>'Entfernen','empty_cart'=>'Ihr Warenkorb ist leer',
        'order_success'=>'Bestellung erfolgreich!','special_instructions'=>'Besondere Anweisungen',
        'delivery_type'=>'Lieferart','room_service'=>'Zimmerservice',
        'table_service'=>'Tischservice','takeaway'=>'Zum Mitnehmen',
        'payment_method'=>'Zahlungsmethode','cash'=>'Bargeld',
        'mpesa'=>'M-Pesa','card'=>'Karte','room_charge'=>'Zimmerrechnung',
        'order_status'=>'Bestellstatus','pending'=>'Ausstehend',
        'confirmed'=>'Bestatigt','preparing'=>'In Zubereitung',
        'ready'=>'Bereit','delivered'=>'Geliefert','cancelled'=>'Storniert',
        'search'=>'Suchen','filter'=>'Filtern','all_categories'=>'Alle Kategorien',
        'available'=>'Verfugbar','unavailable'=>'Nicht Verfugbar',
        'rating'=>'Bewertung','reviews'=>'Rezensionen','write_review'=>'Rezension Schreiben',
        'full_name'=>'Vollstandiger Name','email'=>'E-Mail','phone'=>'Telefon',
        'password'=>'Passwort','confirm_password'=>'Passwort Bestatigen',
        'room_number'=>'Zimmernummer','save_changes'=>'Anderungen Speichern',
        'order_history'=>'Bestellhistorie','no_orders'=>'Noch keine Bestellungen',
        'estimated_time'=>'Geschatzte Zeit','minutes'=>'Minuten',
        'tagline'=>'Leckere Hotelgerichte in Minuten geliefert.',
        'tagline2'=>'Frisch, schnell und voller Geschmack!',
        'why_choose'=>'Warum Uns Wahlen','fast_delivery'=>'Schnelle Lieferung',
        'quality_food'=>'Hochwertige Speisen','easy_ordering'=>'Einfaches Bestellen',
        'track_realtime'=>'Echtzeit-Verfolgung','contact_us'=>'Kontaktieren Sie Uns',
        'send_message'=>'Nachricht Senden','your_message'=>'Ihre Nachricht',
        'subject'=>'Betreff','footer_desc'=>'Premium Hotel-Restauranterlebnis.',
        'quick_links'=>'Schnelllinks','follow_us'=>'Folgen Sie Uns',
        'all_rights'=>'Alle Rechte vorbehalten','calories'=>'kal',
        'prep_time'=>'Zubereitungszeit','view_details'=>'Details Anzeigen',
        'back_to_menu'=>'Zuruck zur Speisekarte','related_items'=>'Das konnte Ihnen gefallen',
        'order_number'=>'Bestellung #','order_date'=>'Bestelldatum',
        'language'=>'Sprache','select_lang'=>'Sprache auswahlen',
        'manage_orders'=>'Bestellungen Verwalten','manage_menu'=>'Speisekarte Verwalten',
        'manage_users'=>'Benutzer Verwalten','reports'=>'Berichte',
        'inventory'=>'Inventar','settings'=>'Einstellungen',
        'total_orders'=>'Gesamtbestellungen','total_revenue'=>'Gesamtumsatz',
        'active_users'=>'Aktive Benutzer','today_orders'=>'Heutige Bestellungen',
        'approve'=>'Genehmigen','reject'=>'Ablehnen','update_status'=>'Status Aktualisieren',
        'add_item'=>'Artikel Hinzufugen','edit'=>'Bearbeiten','delete'=>'Loschen',
        'category'=>'Kategorie','price'=>'Preis','image'=>'Bild',
        'description'=>'Beschreibung','status'=>'Status','actions'=>'Aktionen',
        'add_category'=>'Kategorie Hinzufugen','low_stock'=>'Niedriger Bestand',
        'reorder_level'=>'Nachbestellstufe','current_stock'=>'Aktueller Bestand',
    ],
    'zh' => [
        'home'=>'主页','menu'=>'菜单','about'=>'关于我们','contact'=>'联系我们',
        'cart'=>'购物车','track_order'=>'追踪订单','profile'=>'个人资料',
        'logout'=>'退出','login'=>'登录','register'=>'注册',
        'admin_panel'=>'管理面板','welcome'=>'欢迎',
        'order_now'=>'立即订购','add_to_cart'=>'加入购物车',
        'place_order'=>'提交订单','my_orders'=>'我的订单',
        'notifications'=>'通知','dashboard'=>'仪表盘',
        'browse_menu'=>'浏览菜单并立即订购','explore_categories'=>'探索我们的热门分类',
        'featured_items'=>'精选菜品','your_cart'=>'您的购物车',
        'checkout'=>'结账','total'=>'总计','subtotal'=>'小计',
        'quantity'=>'数量','remove'=>'删除','empty_cart'=>'您的购物车是空的',
        'order_success'=>'订单提交成功！','special_instructions'=>'特殊说明',
        'delivery_type'=>'配送方式','room_service'=>'客房服务',
        'table_service'=>'桌台服务','takeaway'=>'外带',
        'payment_method'=>'付款方式','cash'=>'现金',
        'mpesa'=>'M-Pesa','card'=>'银行卡','room_charge'=>'房间账单',
        'order_status'=>'订单状态','pending'=>'待处理',
        'confirmed'=>'已确认','preparing'=>'准备中',
        'ready'=>'准备好了','delivered'=>'已送达','cancelled'=>'已取消',
        'search'=>'搜索','filter'=>'筛选','all_categories'=>'所有分类',
        'available'=>'可用','unavailable'=>'不可用',
        'rating'=>'评分','reviews'=>'评论','write_review'=>'写评论',
        'full_name'=>'全名','email'=>'电子邮件','phone'=>'电话',
        'password'=>'密码','confirm_password'=>'确认密码',
        'room_number'=>'房间号','save_changes'=>'保存更改',
        'order_history'=>'订单历史','no_orders'=>'暂无订单',
        'estimated_time'=>'预计时间','minutes'=>'分钟',
        'tagline'=>'美味的酒店餐点在几分钟内送到您的餐桌或房间。',
        'tagline2'=>'新鲜、快速、充满风味！',
        'why_choose'=>'为什么选择我们','fast_delivery'=>'快速配送',
        'quality_food'=>'优质食品','easy_ordering'=>'轻松订购',
        'track_realtime'=>'实时追踪','contact_us'=>'联系我们',
        'send_message'=>'发送消息','your_message'=>'您的消息',
        'subject'=>'主题','footer_desc'=>'优质酒店餐饮体验。',
        'quick_links'=>'快速链接','follow_us'=>'关注我们',
        'all_rights'=>'版权所有','calories'=>'卡',
        'prep_time'=>'准备时间','view_details'=>'查看详情',
        'back_to_menu'=>'返回菜单','related_items'=>'您可能也喜欢',
        'order_number'=>'订单 #','order_date'=>'订单日期',
        'language'=>'语言','select_lang'=>'选择语言',
        'manage_orders'=>'管理订单','manage_menu'=>'管理菜单',
        'manage_users'=>'管理用户','reports'=>'报告',
        'inventory'=>'库存','settings'=>'设置',
        'total_orders'=>'总订单','total_revenue'=>'总收入',
        'active_users'=>'活跃用户','today_orders'=>'今日订单',
        'approve'=>'批准','reject'=>'拒绝','update_status'=>'更新状态',
        'add_item'=>'添加项目','edit'=>'编辑','delete'=>'删除',
        'category'=>'分类','price'=>'价格','image'=>'图片',
        'description'=>'描述','status'=>'状态','actions'=>'操作',
        'add_category'=>'添加分类','low_stock'=>'低库存警告',
        'reorder_level'=>'补货水平','current_stock'=>'当前库存',
    ],
];

function t($key) {
    global $translations;
    $lang = $_SESSION['lang'] ?? 'en';
    if (!isset($translations[$lang])) $lang = 'en';
    return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

function getMenuItemName($item) {
    $lang = $_SESSION['lang'] ?? 'en';
    $field = 'name_' . $lang;
    if ($lang !== 'en' && !empty($item[$field])) return $item[$field];
    return $item['name'];
}

function getMenuItemDesc($item) {
    $lang = $_SESSION['lang'] ?? 'en';
    $field = 'description_' . $lang;
    if ($lang !== 'en' && !empty($item[$field])) return $item[$field];
    return $item['description'] ?? '';
}

function getCategoryName($cat) {
    $lang = $_SESSION['lang'] ?? 'en';
    $field = 'name_' . $lang;
    if ($lang !== 'en' && !empty($cat[$field])) return $cat[$field];
    return $cat['name'];
}

function isLoggedIn()  { return isset($_SESSION['user_id']); }
function isAdmin()     { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }

function redirect($url) { header("Location: $url"); exit(); }

function sanitize($data) { return htmlspecialchars(strip_tags(trim($data))); }

function generateOrderNumber() {
    return 'HFO-' . strtoupper(substr(uniqid(), -6)) . '-' . date('Ymd');
}

function getCartCount() {
    return isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
}

function getUnreadNotifications($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $conn->close();
    return $result['cnt'] ?? 0;
}
