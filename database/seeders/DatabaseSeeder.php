<?php

namespace Database\Seeders;

use App\Models\AboutSlide;
use App\Models\Campaign;
use App\Models\GalleryItem;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Trustee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0) {
            User::create([
                'name' => 'Aapulki Admin',
                'email' => 'admin@aapulkipune.org',
                'password' => Hash::make('Aapulki@2026'),
            ]);
        }

        SiteSetting::setMany([
            'site_name' => 'आपुलकी',
            'site_name__en' => 'Aapulki',
            'site_logo' => 'assets/images/aapulkilogoshort.png',
            'footer_logo' => 'assets/images/logo.png',
            'site_tagline' => 'बालकाश्रम व सुधारगृह माजी विद्यार्थी प्रणित संस्था',
            'site_tagline__en' => 'Alumni-Led Child Rehabilitation & Welfare NGO',
            'govt_badge_text' => 'महाराष्ट्र शासन मान्यता प्राप्त संस्था',
            'govt_badge_text__en' => 'Govt. of Maharashtra Recognized NGO',
            'address' => 'पद्मालय, १०१/९५६, गोखलेनगर, पुणे ४११०१६',
            'address__en' => 'Padmalaya, 101/956, Gokhalenagar, Pune 411016',
            'full_address' => 'पद्मालय, १०१/९५६, गोखलेनगर, पुणे - ४११०१६, महाराष्ट्र.',
            'full_address__en' => 'Padmalaya, 101/956, Gokhalenagar, Pune - 411016, Maharashtra.',
            'phone_primary' => '9922489394',
            'phone_secondary' => '9422017762',
            'email' => 'help.aapulki@gmail.com',
            'whatsapp_number' => '919922489394',
            'whatsapp_message' => 'नमस्कार, मला आपुलकी संस्थेविषयी अधिक माहिती हवी आहे.',
            'whatsapp_message__en' => 'Hello, I would like to know more about Aapulki Pune.',
            'facebook_url' => 'https://www.facebook.com/aapulkipune.org',
            'maps_embed_url' => 'https://maps.google.com/maps?q=Gokhale%20Nagar%20Pune&t=&z=14&ie=UTF8&iwloc=&output=embed',

            // Hero
            'hero_quote' => '❝ जो जे वांच्छिल तो ते लाहो ❞',
            'hero_quote__en' => '❝ May Everyone Receive What They Wish For ❞',
            'hero_info' => '१९९५ पासून अखंड सेवारत • शासनमान्य संस्था',
            'hero_info__en' => 'Serving Since 1995 • Govt. Recognized NGO',
            'hero_title_line1' => 'बदल शक्य आहे.',
            'hero_title_line1__en' => 'Change is Possible.',
            'hero_title_line2' => 'गरज तुमच्या "आपुलकी" ची.',
            'hero_title_line2__en' => 'It Needs Your "Aapulki".',
            'hero_narrative' => 'कौटुंबिक व सामाजिक संकटांमुळे निराधार झालेल्या बालकांच्या पुनर्वसन, शिक्षण आणि स्वावलंबनासाठी समर्पित महाराष्ट्रातील एकमेव माजी सुधारगृह व बालकाश्रम विद्यार्थी प्रणित स्वयंसेवी चळवळ.',
            'hero_narrative__en' => 'Maharashtra’s unique voluntary movement led by former alumni of orphanages and remand homes, dedicated to the rehabilitation, education, and self-reliance of destitute children.',
            'hero_image' => 'assets/images/hero_immersive.jpg',
            'hero_stat_1_num' => '२८+',
            'hero_stat_1_num__en' => '28+',
            'hero_stat_1_label' => 'वर्षे अखंड सेवा',
            'hero_stat_1_label__en' => 'Years of Service',
            'hero_stat_2_num' => '१०००+',
            'hero_stat_2_num__en' => '1000+',
            'hero_stat_2_label' => 'मुलांचे पुनर्वसन',
            'hero_stat_2_label__en' => 'Children Rehabilitated',
            'hero_stat_3_num' => '१००%',
            'hero_stat_3_num__en' => '100%',
            'hero_stat_3_label' => 'थेट पारदर्शक मदत',
            'hero_stat_3_label__en' => 'Direct Transparent Aid',
            'hero_stat_4_num' => 'शासनमान्य',
            'hero_stat_4_num__en' => 'Registered',
            'hero_stat_4_label' => 'नोंदणीकृत संस्था',
            'hero_stat_4_label__en' => 'Govt. Recognized Trust',

            // About
            'about_badge' => 'आमची प्रेरणा व मूळ',
            'about_badge__en' => 'Our Origin & Inspiration',
            'about_title' => 'स्वानुभावातून उमटलेली कृतज्ञतेची चळवळ',
            'about_title__en' => 'A Movement of Gratitude Born from Lived Experience',
            'about_p1' => 'इ.स. १९९५ मध्ये श्री. मनोज नारायण दांडेकर आणि श्री. राजेंद्र व्यंकटेश बेलवलकर या दोन ध्येयवादी तरुणांनी \'आपुलकी\' ची स्थापना केली आणि तिचा विस्तार महाराष्ट्रभर नेला. २०१६ मध्ये या संस्थेची रीतसर अधिकृत शासकीय नोंदणी पूर्ण झाली.',
            'about_p1__en' => 'In 1995, two idealistic youth, Shri Manoj Narayan Dandekar and Shri Rajendra Vyankatesh Belwalkar, founded Aapulki and expanded its reach across Maharashtra. The organization completed its official government registration in 2016.',
            'about_p2' => 'या संस्थेचे वेगळेपण हेच की, संस्थेचे संस्थापक व सदस्य हे स्वतः एकेकाळी बालकाश्रम, बालसदन, बालगृह आणि सुधारगृहात वाढलेले विद्यार्थी आहेत. समाजात त्यांनी प्रामाणिकपणे व स्वकष्टाने स्वतःचे स्थान निर्माण केले.',
            'about_p2__en' => 'What makes Aapulki unique is that its founders and members themselves grew up in orphanages, children’s homes, and remand homes, and went on to build honest, self-reliant lives in society.',
            'about_p3' => 'आपुलकीच्या या सर्व सभासदांचे स्वानुभव पुढील पिढीला सोसावे लागू नयेत, यासाठी कृतज्ञतेपोटी ह्या वंचितांना स्वतःच्या पायावर उभे राहता यावे म्हणून आपुलकी अविरत कार्य करत आहे.',
            'about_p3__en' => 'Driven by gratitude and a resolve that the next generation should never endure those same hardships, Aapulki works tirelessly to help underprivileged children stand on their own feet.',
            'about_highlight_title' => 'संवेदनशील समाजाची साथ',
            'about_highlight_title__en' => 'Backed by a Compassionate Society',
            'about_highlight_text' => 'आपला समाज संवेदनशील व सहवेदना जाणणारा असून अत्यंत दातृत्वशील आहे. आपल्या सर्वांच्या निरलस प्रेमामुळे आणि आर्थिक सहाय्यामुळेच ही मुले समाजात सन्मानाने जगू शकत आहेत.',
            'about_highlight_text__en' => 'Our society is deeply empathetic and generous. It is through your selfless love and financial support that these children are able to live with dignity.',
            'about_quote' => '"वंचित बालकांचे संगोपन, शिक्षण आणि स्वावलंबन हेच आमचे जीवितकार्य"',
            'about_quote__en' => '"Nurturing, educating, and empowering underprivileged children is our lifelong mission"',

            // Donate
            'donate_badge' => 'मदत व देणगी',
            'donate_badge__en' => 'Support & Donate',
            'donate_title' => 'तुमचे एक योगदान एका बालकाचे भविष्य घडवू शकते',
            'donate_title__en' => 'Your Single Contribution Can Shape a Child’s Future',
            'donate_desc' => 'आपल्या आर्थिक आणि वस्तुरूप सहाय्याची गरजू आणि वंचित वर्गाला नितांत आवश्यकता आहे. देणगीदारांना कायदेशीर पावती देण्यात येते. आपली छोटीशी मदतही या मुलांच्या जीवनात मोठा बदल घडवून आणू शकते.',
            'donate_desc__en' => 'Your financial and in-kind support is vital for children in need. Official legal receipts are provided to all donors. Even a small contribution can transform a child’s life.',
            'bank_name' => 'Axis Bank',
            'bank_account_name' => 'AAPULKI',
            'bank_branch' => 'Axis Bank – S.B. Road, Pune',
            'bank_account_number' => '922010015680374',
            'bank_ifsc' => 'UTIB0000315',
            'donate_qr_image' => 'assets/images/qr-donate.jpeg',
            'donate_note' => 'देणगी दिल्यानंतर देणगीची अधिकृत पावती मिळवण्यासाठी आपल्या व्यवहाराचा स्क्रीनशॉट किंवा ट्रान्झॅक्शन आयडी help.aapulki@gmail.com किंवा व्हॉट्सॲपवर पाठवावा.',
            'donate_note__en' => 'After donating, please share your transaction screenshot or reference ID via the receipt form below, help.aapulki@gmail.com, or WhatsApp to receive your official receipt.',
        ], 'general');

        if (AboutSlide::count() === 0) {
            AboutSlide::create([
                'title' => ['mr' => 'संस्थापक भेट', 'en' => 'Founders Meet'],
                'subtitle' => ['mr' => 'कार्यकारिणी सदस्य', 'en' => 'Executive Committee'],
                'tag' => ['mr' => 'संस्थापक व सदस्य', 'en' => 'Founders & Members'],
                'description' => ['mr' => 'पद्मालय कार्यालय, गोखलेनगर पुणे येथे कार्यकारिणी बैठक', 'en' => 'Executive committee meeting at Padmalaya Office, Gokhalenagar, Pune'],
                'image_path' => 'assets/images/children-rehab.jpeg',
                'sort_order' => 1,
                'is_active' => true,
            ]);
            AboutSlide::create([
                'title' => ['mr' => 'माजी विद्यार्थी', 'en' => 'Alumni Gathering'],
                'subtitle' => ['mr' => 'स्नेहसंमेलन', 'en' => 'Annual Meet'],
                'tag' => ['mr' => 'स्नेहसंमेलन व स्वयंसेवक', 'en' => 'Alumni & Volunteers'],
                'description' => ['mr' => 'माजी विद्यार्थी व स्वयंसेवकांचे वार्षिक कृतज्ञता संमेलन', 'en' => 'Annual gratitude gathering of alumni and volunteers'],
                'image_path' => 'assets/images/volunteer-work.jpeg',
                'sort_order' => 2,
                'is_active' => true,
            ]);
        }

        if (Program::count() === 0) {
            Program::create([
                'icon' => '🎓',
                'title' => ['mr' => 'शिक्षण व व्यावसायिक प्रशिक्षण', 'en' => 'Education & Vocational Training'],
                'description' => [
                    'mr' => 'बालगृहातून बाहेर पडणाऱ्या १८ वर्षांवरील युवक-युवतींना उच्च शिक्षण, कौशल्य विकास, आणि नोकरीक्षम बनवण्यासाठी पाठबळ देणे.',
                    'en' => 'Supporting youth aging out of children’s homes at 18+ with higher education, skill development, and job-readiness.',
                ],
                'features' => [
                    'mr' => ['शाळा व महाविद्यालयीन फी सहाय्य', 'व्यावसायिक तांत्रिक कोर्सेस', 'करिअर मार्गदर्शन व समुपदेशन'],
                    'en' => ['School & college tuition support', 'Technical & vocational courses', 'Career guidance & counseling'],
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]);
            Program::create([
                'icon' => '🏠',
                'title' => ['mr' => 'पुनर्वसन व निवारा सहाय्य', 'en' => 'Rehabilitation & Shelter Support'],
                'description' => [
                    'mr' => 'कौटुंबिक आपत्ती किंवा अनाथावस्थेमुळे निराधार झालेल्या मुलांचे संगोपन, सुरक्षित निवारा आणि त्यांच्या हक्कांचे संरक्षण करणे.',
                    'en' => 'Providing care, safe shelter, and rights protection for children orphaned or displaced by family crises.',
                ],
                'features' => [
                    'mr' => ['कायदेशीर व शासकीय प्रक्रियेत मदत', 'आरोग्य तपासणी व औषधोपचार', 'अन्नधान्य व कपड्यांची उपलब्धता'],
                    'en' => ['Legal & government documentation aid', 'Health checkups & medical care', 'Nutritious food & clothing support'],
                ],
                'sort_order' => 2,
                'is_active' => true,
            ]);
            Program::create([
                'icon' => '🤝',
                'title' => ['mr' => 'आपत्ती व्यवस्थापन व समाजकार्य', 'en' => 'Disaster Relief & Community Aid'],
                'description' => [
                    'mr' => 'पूर, दुष्काळ किंवा नैसर्गिक संकटात सापडलेल्या दुर्गम गावांना थेट जाऊन अन्न, कपडे, निवारा साहित्य व उपजीविकेची साधने पुरवणे.',
                    'en' => 'Delivering food, clothing, shelter kits, and livelihood restoration directly to remote villages hit by floods or natural disasters.',
                ],
                'features' => [
                    'mr' => ['पूरग्रस्त गावांना थेट आर्थिक व वस्तूरूप मदत', 'रोजगार पुनर्स्थापना (उदा. शिलाई मशीन वाटप)', 'वंचित संस्थांशी समन्वय व सहयोग'],
                    'en' => ['Direct cash & material relief in flood-hit areas', 'Livelihood restoration (e.g. sewing machines)', 'Collaboration with grassroots institutions'],
                ],
                'sort_order' => 3,
                'is_active' => true,
            ]);
        }

        if (Campaign::count() === 0) {
            Campaign::create([
                'badge' => ['mr' => 'थेट ग्राउंड रिपोर्ट', 'en' => 'Ground Report'],
                'date_label' => ['mr' => 'चिपळूण पूर मदत अभियान', 'en' => 'Chiplun Flood Relief Drive'],
                'title' => [
                    'mr' => 'कोकणातील दलवटणे गावाची आपुलकीने सावरलेली वाताहात',
                    'en' => 'Rebuilding Dalvatane Village in Konkan After Devastating Floods',
                ],
                'content' => [
                    'mr' => "गेल्या वर्षी मुसळधार पावसाच्या पुराने कोकणातील चिपळूण मधील दलवटणे या ५० उंबरठे असलेल्या छोट्या गावाची संपूर्ण वाताहात झाली होती. संपर्क तुटल्यामुळे उपासमारीची वेळ आली होती.\n\nअशा आणीबाणीच्या क्षणी 'आपुलकी' च्या कार्यकर्त्यांनी तिथे पोहोचून कपडे, किराणा व रोख रकमेची मदत दिली. ज्यांची शिलाई मशीन वाहून गेली होती त्यांना नवीन मशीन दिली, ज्यांची रिक्षा खराब झाली त्यांना दुरुस्तीसाठी थेट आर्थिक सहाय्य देऊन पुन्हा पायावर उभे केले.",
                    'en' => "Severe monsoon floods devastated Dalvatane, a 50-household village near Chiplun in Konkan, cutting off road access and leaving families without food or essentials.\n\nAapulki volunteers reached the village on the ground with groceries, clothing, and direct financial aid, replacing washed-away sewing machines and funding auto-rickshaw repairs so families could earn their livelihood again.",
                ],
                'image_path' => 'assets/images/event-1.jpg',
                'stats' => [
                    'mr' => [
                        ['value' => '५०+', 'label' => 'कुटुंबांना थेट मदत'],
                        ['value' => '१००%', 'label' => 'थेट ग्रासरूट वाटप'],
                        ['value' => 'रोजगार', 'label' => 'पुनर्स्थापना सहाय्य'],
                    ],
                    'en' => [
                        ['value' => '50+', 'label' => 'Families Helped Directly'],
                        ['value' => '100%', 'label' => 'Grassroots Distribution'],
                        ['value' => 'Livelihood', 'label' => 'Recovery Support'],
                    ],
                ],
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]);
        }

        if (Trustee::count() === 0) {
            $governing = [
                ['name' => ['mr' => 'श्री. मनोज दांडेकर', 'en' => 'Shri Manoj Dandekar'], 'role' => ['mr' => 'संस्थापक अध्यक्ष', 'en' => 'Founder President'], 'note' => ['mr' => 'माजी सुधारगृह विद्यार्थी व सामाजिक कार्यकर्ते', 'en' => 'Remand Home Alumnus & Social Worker'], 'initials' => 'MD', 'sort_order' => 1],
                ['name' => ['mr' => 'श्री. राजेंद्र व्यंकटेश बेलवलकर', 'en' => 'Shri Rajendra Vyankatesh Belwalkar'], 'role' => ['mr' => 'सचिव', 'en' => 'Secretary'], 'note' => ['mr' => 'माजी बालगृह विद्यार्थी व संघटक', 'en' => 'Children’s Home Alumnus & Organizer'], 'initials' => 'RB', 'sort_order' => 2],
                ['name' => ['mr' => 'सौ. मेधा राजेंद्र बेलवलकर', 'en' => 'Smt. Medha Rajendra Belwalkar'], 'role' => ['mr' => 'खजिनदार', 'en' => 'Treasurer'], 'note' => ['mr' => 'आर्थिक नियोजन व व्यवस्थापन', 'en' => 'Financial Planning & Administration'], 'initials' => 'MB', 'sort_order' => 3],
                ['name' => ['mr' => 'सौ. सुनिता अंकुश तिकोने', 'en' => 'Smt. Sunita Ankush Tikone'], 'role' => ['mr' => 'सदस्य', 'en' => 'Member'], 'note' => ['mr' => 'बालकल्याण व महिला समन्वय', 'en' => 'Child Welfare & Women’s Coordination'], 'initials' => 'ST', 'sort_order' => 4],
                ['name' => ['mr' => 'श्रीमती अश्विनी नायर', 'en' => 'Smt. Ashwini Nair'], 'role' => ['mr' => 'सदस्य', 'en' => 'Member'], 'note' => ['mr' => 'कार्यकारी मंडळ सदस्य', 'en' => 'Executive Committee Member'], 'initials' => 'AN', 'sort_order' => 5],
                ['name' => ['mr' => 'श्री. भिमराव लहू नाईक', 'en' => 'Shri Bhimrao Lahu Naik'], 'role' => ['mr' => 'सदस्य', 'en' => 'Member'], 'note' => ['mr' => 'कार्यकारी मंडळ सदस्य', 'en' => 'Executive Committee Member'], 'initials' => 'BN', 'sort_order' => 6],
                ['name' => ['mr' => 'श्री. बाबू कांचन बोस', 'en' => 'Shri Babu Kanchan Bose'], 'role' => ['mr' => 'सदस्य', 'en' => 'Member'], 'note' => ['mr' => 'कार्यकारी मंडळ सदस्य', 'en' => 'Executive Committee Member'], 'initials' => 'BB', 'sort_order' => 7],
            ];
            foreach ($governing as $t) {
                Trustee::create([...$t, 'type' => 'governing_body', 'is_active' => true]);
            }

            $pillars = [
                ['mr' => 'डॉ. सुनीलकुमार लवटे', 'en' => 'Dr. Sunilkumar Lavate'],
                ['mr' => 'सौ. इंदुमती जोंधळे', 'en' => 'Smt. Indumati Jondhale'],
                ['mr' => 'श्री. विजय फळणीकर', 'en' => 'Shri Vijay Phalanikar'],
            ];
            foreach ($pillars as $i => $name) {
                Trustee::create(['name' => $name, 'type' => 'pillar', 'sort_order' => $i + 1, 'is_active' => true]);
            }
        }

        if (GalleryItem::count() === 0) {
            GalleryItem::create([
                'title' => ['mr' => 'लाभार्थी विद्यार्थ्यांचे कौतुक व सन्मान', 'en' => 'Felicitation of Beneficiary Students'],
                'category' => ['mr' => 'विद्यार्थी सन्मान', 'en' => 'Student Felicitation'],
                'image_path' => 'assets/images/community.jpeg',
                'sort_order' => 1,
                'is_active' => true,
            ]);
            GalleryItem::create([
                'title' => ['mr' => 'अक्षरस्पर्श विद्यालय व इतर संस्थांना सहाय्य', 'en' => 'Support to Aksharsparsh School & Partner Homes'],
                'category' => ['mr' => 'संस्था सहाय्य', 'en' => 'Institutional Aid'],
                'image_path' => 'assets/images/volunteer-work.jpeg',
                'sort_order' => 2,
                'is_active' => true,
            ]);
            GalleryItem::create([
                'title' => ['mr' => 'समविचारी सामाजिक संस्थांच्या मान्यवरांच्या भेटी', 'en' => 'Visits with Like-Minded Social Leaders'],
                'category' => ['mr' => 'मान्यवर भेट', 'en' => 'Community Visits'],
                'image_path' => 'assets/images/children-rehab.jpeg',
                'sort_order' => 3,
                'is_active' => true,
            ]);
        }
    }
}
