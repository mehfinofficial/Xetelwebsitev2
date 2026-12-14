<?php
/* ===================================================================
   Riya: all conversation content lives here. UI only for now.
   Later: replace the arrays below with DB reads (same shape) and the
   page needs no other change. Edit text freely, nothing else depends on it.

   Option shapes:  ['t' => 'label', 'go' => 'nodeId']   continue the chat
                   ['t' => 'label', 'href' => 'url']    open a page / call / WhatsApp
                   add 'p' => 1 to make an option the highlighted one
   =================================================================== */

$riyaPhone   = '+919622797999';
$riyaPhoneUi = '+91 96227 97999';
$riyaEmail   = 'support@xetel.in';
$riyaWa      = 'https://wa.me/919622797999?text=' . rawurlencode('Hi Xetel, I need some help.');

/* ---- industries (same names and lines as softwares.php) ----
   slug => [name, line, search words, pricing software slug or '']  */
$riyaIndustries = [
  'accounting' => ['Accounting',        'Billing, ledgers and GST returns for your books.',      'ca chartered accountant bookkeeping tax', 'accounting'],
  'pharmacy'   => ['Pharmacy',          'Batch, expiry and stock control for medicine stores.',  'medical store chemist medicine drug', 'pharma'],
  'school'     => ['School',            'Admissions, fees, attendance and results together.',    'college institute education students fees coaching', 'school'],
  'hotel'      => ['Hotel',             'Rooms, bookings and guest billing in one place.',       'resort lodge guest house rooms stay', ''],
  'restaurant' => ['Restaurant',        'Table billing, kitchen orders and stock control.',      'cafe food dhaba kitchen dining pos', ''],
  'transport'  => ['Transport',         'Trips, vehicles and freight billing made simple.',      'logistics trucks fleet freight vehicle courier', 'transport'],
  'lab'        => ['Medical Lab',       'Patient tests, reports and billing in one flow.',       'pathology diagnostic lab clinic', 'lab'],
  'mandi'      => ['Mandi',             'Commission, farmer accounts and daily rates managed.',  'commission agent anaj sabji grain vegetable', 'mandi'],
  'driving'    => ['Driving Institute', 'Learners, lessons, fees and licence tracking.',         'driving school learner licence rto', ''],
  'retail'     => ['Retail Shop',       'Fast counter billing with stock always in sync.',       'store shop pos counter', ''],
  'ecommerce'  => ['Ecommerce',         'Online orders, stock and invoices under one roof.',     'online store website marketplace', ''],
  'fmcg'       => ['FMCG',              'Distributor billing, schemes and stock tracking.',      'distributor wholesale dealer consumer goods', ''],
  'autoparts'  => ['Auto Parts',        'Spare parts stock, part numbers and quick billing.',    'spare parts garage automobile car bike', ''],
  'food'       => ['Food & Beverages',  'Batches, raw materials and production costing.',        'bakery dairy snacks drinks manufacturing', ''],
  'chemical'   => ['Chemical',          'Batch and grade records with GST billing.',             'chemicals dyes industrial', ''],
  'hardware'   => ['Computer Hardware', 'Serial numbers, warranty and stock tracking.',          'laptop pc it computers peripherals', ''],
  'furniture'  => ['Furniture',         'Showroom orders, deliveries and stock records.',        'sofa wood interior showroom', ''],
  'books'      => ['Book Publishing',   'Titles, print runs, stock and distributor billing.',    'books publisher printing press', ''],
  'electrical' => ['Electrical',        'Item variants, rates and quick GST invoices.',          'wires switches lighting hardware', ''],
  'paint'      => ['Paint',             'Shade, size and stock tracking with fast billing.',     'paints colour hardware', ''],
  'mobile'     => ['Mobile',            'Handset stock, accessories and recharge billing.',      'mobile shop phone smartphone accessories recharge', ''],
  'garments'   => ['Garments',          'Size and colour stock with quick billing.',             'clothing clothes apparel textile boutique fashion', ''],
  'jewellery'  => ['Jewellery',         'Weight, purity and making charges in every bill.',      'gold silver jeweller ornaments', ''],
  'agri'       => ['Agriculture',       'Seeds, fertiliser and farmer billing handled.',         'farm farming seeds fertilizer crop', ''],
  'stationery' => ['Stationery',        'A wide item range and quick counter billing.',         'pens office supplies', ''],
  'grocery'    => ['Grocery',           'Quick billing, expiry alerts and stock control.',       'kirana supermarket general store provisions', ''],
];
/* shown as buttons in the chat; everything else is found by typing */
$riyaPicks = ['pharmacy', 'retail', 'school', 'accounting', 'transport', 'lab', 'mandi', 'hotel'];

/* ---- what Riya says per page ---- */
$riyaPages = [
  'home' => [
    'label' => 'Home',
    'nudge' => 'Hi, how can I help you?',
    'hello' => ['Hi, I’m Riya, Xetel’s assistant.', 'I can show you how Xetel works for your business, explain the plans, or set up a demo.'],
    'again' => 'You’re on the home page. Want a quick look around?',
    'opts'  => [
      ['t' => 'Find software for my business', 'go' => 'industries'],
      ['t' => 'Check pricing', 'go' => 'pricing'],
      ['t' => 'Support', 'go' => 'help'],
      ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1],
    ],
  ],
  'softwares' => [
    'label' => 'Softwares',
    'nudge' => 'Hi, how can I help you?',
    'hello' => ['Hi, I’m Riya, Xetel’s assistant.', 'Tell me what business you run and I’ll point you to the right software.'],
    'again' => 'You’re browsing softwares. Tell me your business and I’ll narrow it down.',
    'opts'  => [
      ['t' => 'Pick my business', 'go' => 'industries'],
      ['t' => 'My business isn’t listed', 'go' => 'notlisted'],
      ['t' => 'Can I see it working?', 'go' => 'demo', 'p' => 1],
    ],
  ],
  'pricing' => [
    'label' => 'Pricing',
    'nudge' => 'Need help choosing a suitable plan?',
    'hello' => ['Hi, I’m Riya, Xetel’s assistant.', 'I can help you choose a plan, or explain what the prices include.'],
    'again' => 'You’re on pricing. Want help choosing a plan?',
    'opts'  => [
      ['t' => 'Which plan fits me?', 'go' => 'planpick'],
      ['t' => 'Is GST included?', 'go' => 'gstprice'],
      ['t' => 'Rupees or dollars?', 'go' => 'currency'],
      ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1],
    ],
  ],
  'updates' => [
    'label' => 'Updates',
    'nudge' => 'Would you like to know what is new?',
    'hello' => ['Hi, I’m Riya, Xetel’s assistant.', 'I can help you find your way around updates, or answer anything about Xetel.'],
    'again' => 'You’re on updates. Want help finding something?',
    'opts'  => [
      ['t' => 'What’s on this page?', 'go' => 'upd_info'],
      ['t' => 'Will I get these updates?', 'go' => 'upd_mine'],
      ['t' => 'Find software for my business', 'go' => 'industries'],
      ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1],
    ],
  ],
];
$riyaPage = isset($riyaPages[$activePage ?? '']) ? $activePage : 'home';

/* ---- the conversation ---- */
$riyaMenu = [
  ['t' => 'Find software for my business', 'go' => 'industries'],
  ['t' => 'Check pricing', 'go' => 'pricing'],
  ['t' => 'Talk to the team', 'go' => 'support'],
  ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1],
];

$riyaNodes = [
  'menu' => ['say' => ['What would you like to do?'], 'opts' => $riyaMenu],

  'industries' => ['say' => ['Which one is closest to your business?', 'You can also type it, like “garments” or “hotel”.'], 'opts' => []],
  'notlisted'  => ['say' => ['Xetel is built for more than 35 industries. Type your business below and I’ll check.', 'If it isn’t listed, our team will tell you honestly whether it fits.'],
                   'opts' => [['t' => 'Talk to the team', 'go' => 'support'], ['t' => 'Browse all softwares', 'href' => 'softwares.php']]],

  'how' => ['say' => ['Xetel handles billing, stock and GST in one place. The desktop software works offline, so billing never stops when your internet does.',
                      'Connect whenever you like to sync with the mobile app and cloud backup.'],
            'opts' => [['t' => 'Is it GST ready?', 'go' => 'gst'], ['t' => 'Can I use it on my phone?', 'go' => 'app'], ['t' => 'Is my data safe?', 'go' => 'safe'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],
  'gst' => ['say' => ['Yes. It handles GST invoicing, e-way bills, GST ledgers and ITC records, and reconciles GSTR-1, 2A, 2B and 3B in one click.'],
            'opts' => [['t' => 'Check pricing', 'go' => 'pricing'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],
  'app' => ['say' => ['Yes. The Xetel app syncs instantly with your desktop software. You can create bills, check stock and view reports from anywhere.'],
            'opts' => [['t' => 'Get the app', 'href' => 'index.php#app'], ['t' => 'Is my data safe?', 'go' => 'safe']]],
  'safe' => ['say' => ['Your data is backed up to the cloud automatically and can be restored any time, from any device. Access is controlled with user and role permissions.'],
             'opts' => [['t' => 'Can I manage many branches?', 'go' => 'branches'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],
  'branches' => ['say' => ['Yes. Multi-branch management lets you run every location from one software, with stock and reports in one place.'],
                 'opts' => [['t' => 'Which plan fits me?', 'go' => 'planpick'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],

  /* pricing: plan facts mirror $tiers in pricing.php. No amounts here, so nothing goes out of date. */
  'pricing' => ['say' => ['Every software has three plans: Starter, Business and Premium. Prices are per year, and you can see them in rupees or US dollars.'],
                'opts' => [['t' => 'Which plan fits me?', 'go' => 'planpick'], ['t' => 'Is GST included?', 'go' => 'gstprice'], ['t' => 'See all prices', 'href' => 'pricing.php'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],
  'planpick' => ['say' => ['Easy way to choose: think of how many people use it and how many branches you have today.'],
                 'opts' => [['t' => 'Just me, one counter', 'go' => 'plan_starter'], ['t' => 'A small team, a few branches', 'go' => 'plan_business'], ['t' => 'Many users or branches', 'go' => 'plan_premium']]],
  'plan_starter'  => ['say' => ['Starter fits you. It covers 1 user and 1 branch, with billing, inventory and GST invoicing.'],
                      'opts' => [['t' => 'See Starter prices', 'href' => 'pricing.php'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],
  'plan_business' => ['say' => ['Business fits you. It covers up to 5 users and 3 branches, and adds e-way bills, GSTR reconciliation, the mobile app and cloud backup.'],
                      'opts' => [['t' => 'See Business prices', 'href' => 'pricing.php'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],
  'plan_premium'  => ['say' => ['Premium fits you. It has unlimited users and branches, user and role access, and priority support.'],
                      'opts' => [['t' => 'See Premium prices', 'href' => 'pricing.php'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],
  'gstprice' => ['say' => ['No. Prices in rupees are before 18% GST, which is added at billing.'],
                 'opts' => [['t' => 'Which plan fits me?', 'go' => 'planpick'], ['t' => 'Rupees or dollars?', 'go' => 'currency']]],
  'currency' => ['say' => ['“India & South Asia” shows rupees. “Other Countries” shows US dollars. Use the switch above the plans, and I’ll remember your choice.'],
                 'opts' => [['t' => 'Which plan fits me?', 'go' => 'planpick'], ['t' => 'Book a demo', 'go' => 'demo', 'p' => 1]]],

  'upd_info' => ['say' => ['This page lists new features, improvements and announcements. Use the tabs to filter, or open a post to read the details.'],
                 'opts' => [['t' => 'Will I get these updates?', 'go' => 'upd_mine'], ['t' => 'Talk to the team', 'go' => 'support']]],
  'upd_mine' => ['say' => ['Each post names the software it is for, next to the date. If you’re not sure it applies to you, our team can tell you.'],
                 'opts' => [['t' => 'Talk to the team', 'go' => 'support'], ['t' => 'Find software for my business', 'go' => 'industries']]],

  'demo' => ['say' => ['A demo is the best way to see Xetel for your business. Our team will walk you through the software for your industry.', 'May I have your mobile number to take this forward?'],
             'ask' => 'phone'],
  'demo_done' => ['say' => ['Thank you, I’ve got your number. Our team will call you shortly.'],
                  'opts' => [['t' => 'Back to start', 'go' => 'menu']]],

  'support' => ['say' => ['Happy to connect you with a person. Pick what suits you.'],
                'opts' => [['t' => 'Call ' . $riyaPhoneUi, 'href' => 'tel:' . $riyaPhone, 'p' => 1], ['t' => 'WhatsApp us', 'href' => $riyaWa], ['t' => 'Leave my number', 'go' => 'demo']]],
  /* Support: Riya asks for the problem, then the person types it (no buttons). 'mode' => 'support' makes riya.js
     read the next messages as the issue; the replies come from $riyaSupport below. */
  'help' => ['say' => ['Hi, happy to help. What issue are you facing in Xetel?'], 'opts' => [], 'mode' => 'support'],
  'fallback' => ['say' => ['I didn’t catch that. I can help with these:'], 'opts' => $riyaMenu],
];

/* every industry gets its own answer */
foreach ($riyaIndustries as $slug => $i) {
  $pricing = $i[3] ? 'pricing.php?software=' . $i[3] : 'pricing.php';
  $riyaNodes['ind_' . $slug] = [
    'ind' => $i[0],
    'say' => [$i[0] . ': ' . $i[1], 'Want to see it working for ' . $i[0] . '?'],
    'opts' => [['t' => 'Book a demo', 'go' => 'demo', 'p' => 1], ['t' => 'See ' . $i[0] . ' pricing', 'href' => $pricing], ['t' => 'Pick another business', 'go' => 'industries']],
  ];
}
foreach ($riyaPicks as $slug) {
  $riyaNodes['industries']['opts'][] = ['t' => $riyaIndustries[$slug][0], 'go' => 'ind_' . $slug];
}
$riyaNodes['industries']['opts'][] = ['t' => 'Something else', 'go' => 'notlisted'];

/* opening and “you moved pages” messages, built from the page text above */
foreach ($riyaPages as $k => $p) {
  $riyaNodes['start_' . $k] = ['say' => $p['hello'], 'opts' => $p['opts']];
  $riyaNodes['again_' . $k] = ['say' => [$p['again']], 'opts' => $p['opts']];
}

/* ---- typed words: comma separated, each stem or phrase is matched at the start of a word ----
   s = 1 means it wins over an industry match (so “pharmacy price” goes to pricing) */
$riyaIntents = [
  ['k' => 'demo,trial,appointment,call back,callback,show me', 's' => 1, 'go' => 'demo'],
  ['k' => 'human,agent,person,talk,speak,whatsapp,contact,phone number,mobile number', 's' => 1, 'go' => 'support'],
  ['k' => 'support,help,problem,issue,error,complaint,not working,bug', 's' => 1, 'go' => 'help'],
  ['k' => 'pric,cost,plan,rate,charge,subscription,how much,buy', 's' => 1, 'go' => 'pricing'],
  ['k' => 'gst,eway,e-way,return,gstr,itc,invoice', 's' => 0, 'go' => 'gst'],
  ['k' => 'app,android,iphone,ios', 's' => 1, 'go' => 'app'],
  ['k' => 'safe,secure,backup,cloud,data,security', 's' => 0, 'go' => 'safe'],
  ['k' => 'branch,multi,location', 's' => 0, 'go' => 'branches'],
  ['k' => 'offline,internet,work,how', 's' => 0, 'go' => 'how'],
  ['k' => 'update,release,new,feature', 's' => 0, 'go' => 'upd_info'],
  ['k' => 'hi,hello,hey,namaste,hii', 's' => 0, 'go' => 'menu'],
];

/* ---- support replies ----
   issues: each has comma separated words (matched at the start of a word, short ones whole) and the lines Riya says.
   Plain text only. The phone number and email in a reply become links automatically.
   Check these troubleshooting lines with your support team before going live. */
$riyaSupportTail = 'If it still does not work, call us on ' . $riyaPhoneUi . ' or write to ' . $riyaEmail . '.';
$riyaSupport = [
  'issues' => [
    ['id' => 'einv', 'k' => 'e-invoice,einvoice,e invoice,irn', 'say' => ['For e-invoice, first check that your internet is working and that the party’s GSTIN and invoice details are filled in correctly.', $riyaSupportTail]],
    ['id' => 'eway', 'k' => 'e-way,eway,ewb', 'say' => ['For an e-way bill, please check the vehicle number, distance and the party’s GSTIN on the invoice, and that your internet is working.', $riyaSupportTail]],
    ['id' => 'backup', 'k' => 'backup,restore,restoring', 'say' => ['For backup or restore, please keep Xetel connected to the internet until it finishes, and make sure your device has enough free space.', $riyaSupportTail]],
    ['id' => 'gst', 'k' => 'gst,gstr,gst return,reconcil,2a,2b,3b', 'say' => ['For GST returns, please check that the return period and the party GSTINs are correct before you reconcile again.', $riyaSupportTail]],
    ['id' => 'app', 'k' => 'sync,app,android,iphone,ios', 'say' => ['For the mobile app, please check that the app and your desktop software are both online and signed in to the same account.', $riyaSupportTail]],
    ['id' => 'login', 'k' => 'login,log in,password,otp,licence,license,activation,expired', 'say' => ['For login or licence trouble, please check your user ID and password, and that your plan is active.', $riyaSupportTail]],
    ['id' => 'print', 'k' => 'print,printer,printing', 'say' => ['For printing, please check that the printer is connected and set as the default one, then try the print again.', $riyaSupportTail]],
    ['id' => 'slow', 'k' => 'slow,hang,hanging,freez,crash,stuck,not opening,not open', 'say' => ['Please close Xetel completely and open it again. If your computer is also slow, restarting it can help.', $riyaSupportTail]],
  ],
  /* words that say nothing about the problem itself, so “help needed” gets asked to describe it */
  'generic' => 'help,helps,helping,need,needed,problem,problems,issue,issues,error,errors,not,no,working,work,works,support,please,pls,plz,hi,hello,hey,something,wrong,does,doesnt,dont,cant,cannot,unable,facing,having,getting,xetel,software,it,is,my,me,i,a,an,the,to,with,in,on',
  'vague'   => ['Could you describe it in a line, like “e-invoice not generating” or “backup not restoring”?'],
  /* step 2: something was said, but it didn't match. Offer the common areas as tap options before handing over. */
  'area'    => ['Thanks, I’ve noted that. Which of these is closest to your issue?'],
  /* step 3: hand over to the team, with what helps them fix it faster */
  'miss'    => ['Thanks for explaining. This one needs our support team to look at it directly, so it gets fixed properly.',
                'Please call us on ' . $riyaPhoneUi . ' or write to ' . $riyaEmail . '. If you write, add a screenshot of the error and your business name so they can help you faster.'],
];

/* tap options for step 2, and the answers they open. Each answer offers “Still not working” (hand over) or a way back. */
$riyaNodes['sup_miss'] = ['say' => $riyaSupport['miss'], 'opts' => [['t' => 'Back to start', 'go' => 'menu']]];
foreach ($riyaSupport['issues'] as $i) {
  $riyaNodes['sup_' . $i['id']] = ['say' => $i['say'], 'opts' => [['t' => 'Still not working', 'go' => 'sup_miss'], ['t' => 'Back to start', 'go' => 'menu']]];
}
$riyaSupport['areaOpts'] = [
  ['t' => 'E-invoice',        'go' => 'sup_einv'],
  ['t' => 'E-way bill',       'go' => 'sup_eway'],
  ['t' => 'GST returns',      'go' => 'sup_gst'],
  ['t' => 'Backup & restore', 'go' => 'sup_backup'],
  ['t' => 'Mobile app',       'go' => 'sup_app'],
  ['t' => 'Something else',   'go' => 'sup_miss'],
];

$riyaIndexList = [];
foreach ($riyaIndustries as $slug => $i) {
  $riyaIndexList[] = ['id' => 'ind_' . $slug, 'key' => strtolower($i[0] . ' ' . $i[2])];
}

$riyaConfig = [
  'page'      => $riyaPage,
  'label'     => $riyaPages[$riyaPage]['label'],
  'nudge'     => $riyaPages[$riyaPage]['nudge'],
  'nodes'     => $riyaNodes,
  'intents'   => $riyaIntents,
  'industries'=> $riyaIndexList,
  'support'   => $riyaSupport,
];