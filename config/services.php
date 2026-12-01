<?php

return [
    'logistics' => [
        'icon'  => '🚚',
        'title' => ['en' => 'Logistics / Cargo', 'bn' => 'লজিস্টিকস / কার্গো'],
        'desc'  => ['en' => 'Ship products between China and Bangladesh', 'bn' => 'চীন ও বাংলাদেশের মধ্যে পণ্য পরিবহন'],
        'fields' => [
            'origin' => [
                'label' => ['en' => 'Shipping From', 'bn' => 'কোথা থেকে পাঠাবেন'],
                'type'  => 'select',
                'options' => [
                    'china_to_bd' => ['en' => 'China → Bangladesh', 'bn' => 'চীন → বাংলাদেশ'],
                    'bd_to_china' => ['en' => 'Bangladesh → China', 'bn' => 'বাংলাদেশ → চীন'],
                ],
                'required' => true
            ],
            'cargo_type' => [
                'label' => ['en' => 'Cargo Type', 'bn' => 'কার্গোর ধরন'],
                'type'  => 'select',
                'options' => [
                    'express' => ['en' => 'Express (1 day)', 'bn' => 'এক্সপ্রেস (১ দিন)'],
                    'air'     => ['en' => 'Air Cargo (6-7 days)', 'bn' => 'এয়ার কার্গো (৬-৭ দিন)'],
                    'sea'     => ['en' => 'Sea Cargo (30-45 days)', 'bn' => 'সি কার্গো (৩০-৪৫ দিন)'],
                ],
                'required' => true
            ],
            'product_name' => [
                'label' => ['en' => 'Product Name', 'bn' => 'পণ্যের নাম'],
                'type'  => 'text',
                'required' => true
            ],
            'quantity' => [
                'label' => ['en' => 'Quantity', 'bn' => 'পরিমাণ'],
                'type'  => 'text',
                'required' => true
            ],
            'weight_kg' => [
                'label' => ['en' => 'Weight (kg)', 'bn' => 'ওজন (কেজি)'],
                'type'  => 'number',
                'required' => false
            ],
            'delivery_address' => [
                'label' => ['en' => 'Delivery Address', 'bn' => 'ডেলিভারি ঠিকানা'],
                'type'  => 'textarea',
                'required' => true
            ],
            'product_images' => [
                'label' => ['en' => 'Product Images', 'bn' => 'পণ্যের ছবি'],
                'type'  => 'file',
                'required' => false
            ]
        ]
    ],
    
    'visa_processing' => [
        'icon'  => '🛂',
        'title' => ['en' => 'Visa Processing', 'bn' => 'ভিসা প্রসেসিং'],
        'desc'  => ['en' => 'China visa assistance', 'bn' => 'চীন ভিসা সহায়তা'],
        'fields' => [
            'visa_type' => [
                'label' => ['en' => 'Visa Type', 'bn' => 'ভিসার ধরন'],
                'type'  => 'select',
                'options' => [
                    'business' => ['en' => 'Business Visa (M)', 'bn' => 'বিজনেস ভিসা'],
                    'student'  => ['en' => 'Student Visa (X1/X2)', 'bn' => 'স্টুডেন্ট ভিসা'],
                    'tourist'  => ['en' => 'Tourist Visa (L)', 'bn' => 'ট্যুরিস্ট ভিসা'],
                ],
                'required' => true
            ],
            'full_name' => [
                'label' => ['en' => 'Full Name (as in Passport)', 'bn' => 'পূর্ণ নাম'],
                'type'  => 'text',
                'required' => true
            ],
            'passport_number' => [
                'label' => ['en' => 'Passport Number', 'bn' => 'পাসপোর্ট নম্বর'],
                'type'  => 'text',
                'required' => true
            ],
            'passport_expiry' => [
                'label' => ['en' => 'Passport Expiry Date', 'bn' => 'পাসপোর্টের মেয়াদ'],
                'type'  => 'date',
                'required' => true
            ],
            'passport_copy' => [
                'label' => ['en' => 'Passport Copy', 'bn' => 'পাসপোর্ট কপি'],
                'type'  => 'file',
                'required' => true
            ],
        ]
    ],
    
    'business_tour' => [
        'icon'  => '🧳',
        'title' => ['en' => 'Business Tour', 'bn' => 'বিজনেস ট্যুর'],
        'desc'  => ['en' => 'China market visit support', 'bn' => 'চীন মার্কেট ভিজিট'],
        'fields' => [
            'persons' => [
                'label' => ['en' => 'Number of Persons', 'bn' => 'কতজন যাবেন'],
                'type'  => 'number',
                'required' => true
            ],
            'travel_date' => [
                'label' => ['en' => 'Travel Date', 'bn' => 'যাত্রার তারিখ'],
                'type'  => 'date',
                'required' => true
            ],
            'purpose' => [
                'label' => ['en' => 'Purpose', 'bn' => 'উদ্দেশ্য'],
                'type'  => 'textarea',
                'required' => true
            ],
        ]
    ],
    
    'student_admission' => [
        'icon'  => '🎓',
        'title' => ['en' => 'Student Admission', 'bn' => 'স্টুডেন্ট অ্যাডমিশন'],
        'desc'  => ['en' => 'University admission support', 'bn' => 'বিশ্ববিদ্যালয়ে ভর্তি সহায়তা'],
        'fields' => [
            'university' => [
                'label' => ['en' => 'Desired University', 'bn' => 'কাঙ্ক্ষিত বিশ্ববিদ্যালয়'],
                'type'  => 'text',
                'required' => true
            ],
            'degree_level' => [
                'label' => ['en' => 'Degree Level', 'bn' => 'ডিগ্রি লেভেল'],
                'type'  => 'select',
                'options' => [
                    'bachelor' => ['en' => 'Bachelor', 'bn' => 'ব্যাচেলর'],
                    'master'   => ['en' => 'Master', 'bn' => 'মাস্টার'],
                ],
                'required' => true
            ],
        ]
    ],
    
    'product_sourcing' => [
        'icon'  => '📦',
        'title' => ['en' => 'Product Sourcing', 'bn' => 'প্রোডাক্ট সোর্সিং'],
        'desc'  => ['en' => 'Find products in China', 'bn' => 'চীনে পণ্য খুঁজুন'],
        'fields' => [
            'product_name' => [
                'label' => ['en' => 'Product Name', 'bn' => 'পণ্যের নাম'],
                'type'  => 'text',
                'required' => true
            ],
            'product_link' => [
                'label' => ['en' => 'Product Link (1688, Alibaba)', 'bn' => 'প্রোডাক্ট লিংক'],
                'type'  => 'url',
                'required' => false
            ],
            'target_price' => [
                'label' => ['en' => 'Target Price', 'bn' => 'টার্গেট দাম'],
                'type'  => 'text',
                'required' => false
            ],
        ]
    ],
    
    'buying_support' => [
        'icon'  => '💰',
        'title' => ['en' => 'Buying Support', 'bn' => 'বায়িং সাপোর্ট'],
        'desc'  => ['en' => 'Payment coordination', 'bn' => 'পেমেন্ট সহায়তা'],
        'fields' => [
            'product_details' => [
                'label' => ['en' => 'Product Details', 'bn' => 'পণ্যের বিবরণ'],
                'type'  => 'textarea',
                'required' => true
            ],
            'budget' => [
                'label' => ['en' => 'Budget', 'bn' => 'বাজেট'],
                'type'  => 'text',
                'required' => true
            ],
        ]
    ],
    
    'canton_fair' => [
        'icon'  => '🏛️',
        'title' => ['en' => 'Canton Fair Support', 'bn' => 'ক্যান্টন ফেয়ার সাপোর্ট'],
        'desc'  => ['en' => 'Travel support for Canton Fair', 'bn' => 'ক্যান্টন ফেয়ার ভ্রমণ সহায়তা'],
        'fields' => [
            'fair_session' => [
                'label' => ['en' => 'Fair Session', 'bn' => 'ফেয়ার সেশন'],
                'type'  => 'select',
                'options' => [
                    'session1' => ['en' => 'Session 1', 'bn' => 'সেশন ১'],
                    'session2' => ['en' => 'Session 2', 'bn' => 'সেশন ২'],
                    'session3' => ['en' => 'Session 3', 'bn' => 'সেশন ৩'],
                ],
                'required' => true
            ],
            'services_needed' => [
                'label' => ['en' => 'Services Needed', 'bn' => 'প্রয়োজনীয় সেবা'],
                'type'  => 'textarea',
                'required' => true
            ],
        ]
    ],
];