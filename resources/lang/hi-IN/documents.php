<?php

return [

    'edit_columns'              => 'कॉलम संपादित करें',
    'empty_items'               => 'आपने कोई आइटम नहीं जोड़ा है।',
    'grand_total'               => 'कुल योग',
    'accept_payment_online'     => 'ऑनलाइन भुगतान स्वीकार करें',
    'transaction'               => ':account का उपयोग करके :amount का भुगतान किया गया था।',
    'portal_transaction'        => ':payment_method का उपयोग करके :amount का भुगतान किया गया था।',
    'billing'                   => 'बिलिंग',
    'advanced'                  => 'अग्रिम',

    'item_price_hidden'         => 'यह कॉलम आपके :type पर छिपा हुआ है।',

    'actions' => [
        'cancel'                => 'रद्द करें',
    ],

    'invoice_detail' => [
        'marked'                => '<b>आपने</b> इस चालान को इस रूप में चिह्नित किया है',
        'services'              => 'सेवाएं',
        'another_item'          => 'एक और आइटम',
        'another_description'   => 'और एक और विवरण',
        'more_item'             => '+:count और आइटम',
    ],

    'statuses' => [
        'draft'                 => 'ड्राफ्ट',
        'sent'                  => 'भेजे गए',
        'expired'               => 'समय-सीमा समाप्त',
        'viewed'                => 'देखा गया',
        'approved'              => 'स्वीकृत',
        'received'              => 'प्राप्त हुआ',
        'refused'               => 'मना कर दिया',
        'restored'              => 'पुनः स्थापित किए गए',
        'reversed'              => 'प्रत्यावर्तित',
        'partial'               => 'आंशिक',
        'paid'                  => 'भुगतान किया है',
        'pending'               => 'अपूर्ण',
        'invoiced'              => 'चालान की गई',
        'overdue'               => 'अतिदेय',
        'unpaid'                => 'भुगतान नहीं किया है',
        'cancelled'             => 'रद्द कर दिया',
        'voided'                => 'अमान्य किया गया',
        'completed'             => 'पूरा हो गया',
        'shipped'               => 'भेज दिया गया',
        'refunded'              => 'वापसी की गई है',
        'failed'                => 'विफल रहा',
        'denied'                => 'अस्वीकृत',
        'processed'             => 'प्रक्रिया की गई',
        'open'                  => 'खुला',
        'closed'                => 'बंद कर दिया',
        'billed'                => 'बिल किया हुआ',
        'delivered'             => 'पहुंचा दिया',
        'returned'              => 'लौटाया हुआ',
        'drawn'                 => 'निर्मित',
        'not_billed'            => 'बिल नहीं दिया',
        'issued'                => 'जारी किए गए',
        'not_invoiced'          => 'चालान नहीं हुआ',
        'confirmed'             => 'पुष्टि की गई',
        'not_confirmed'         => 'पुष्टि नहीं',
        'active'                => 'सक्रिय',
        'ended'                 => 'समाप्त',
    ],

    'form_description' => [
        'companies'             => 'अपनी कंपनी का पता, लोगो और अन्य जानकारी बदलें।',
        'billing'               => 'आपके दस्तावेज़ में बिलिंग विवरण दिखाई देता है।',
        'advanced'              => 'श्रेणी का चयन करें, पाद लेख जोड़ें या संपादित करें, और अपनी  :type में अनुलग्नक(attachment) जोड़ें',
        'attachment'            => 'इस :type से जुड़ी फ़ाइलें डाउनलोड करें',
    ],

    'slider' => [
        'create'            => ':user ने यह :type :date को बनाया',
        'create_recurring'  => ':user ने यह आवर्ती टेम्पलेट :date को बनाया',
        'send'              => ':user ने यह :type :date को भेजा',
        'schedule'          => ':date  के बाद से हर :interval :frequency में दोहराएं',
        'children'          => ':count :type स्वचालित रूप से बनाए गए थे',
        'cancel'            => ':user ने यह :type :date को रद्द किया',
    ],

    'messages' => [
        'email_sent'            => ':type ईमेल भेजा गया है!',
        'restored'              => ':type बहाल कर दिया गया है!',
        'marked_as'             => ':type :status के रूप में चिह्नित !',
        'marked_sent'           => ':type भेजे गए के रूप में मार्क किया गया!',
        'marked_paid'           => ':type भुगतान के रूप में मार्क किया गया!',
        'marked_viewed'         => ':type देखे गए के रूप में मार्क किया गया!',
        'marked_cancelled'      => ':type रद्द के रूप में मार्क किया गया!',
        'marked_received'       => ':type प्राप्त किए गए के रूप में चिह्नित किया गया!',
        'paid_by_payments'      => 'किसी दस्तावेज़ का भुगतान केवल उसमें भुगतान जोड़कर होता है।',
    ],

    'recurring' => [
        'auto_generated'        => 'स्व - उत्पन्न',

        'tooltip' => [
            'document_date'     => ':type की तारीख स्वचालित रूप से :type अनुसूची और आवृत्ति के आधार पर असाइन की जाएगी।',
            'document_number'   => 'प्रत्येक आवर्ती :type उत्पन्न होने पर :type संख्या स्वचालित रूप से असाइन की जाएगी।',
        ],
    ],

    'empty_attachments'         => 'इस :type से कोई फ़ाइल अनुलग्नित नहीं है',
];
