<?php

namespace Database\Seeders;

use App\Http\Controllers\Admin\ContentController;
use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ContentController::GALLERY_CATEGORIES;

        $items = [
            [
                'title' => ['mr' => 'लाभार्थी विद्यार्थ्यांचे कौतुक व सन्मान', 'en' => 'Felicitation of Beneficiary Students'],
                'category_key' => 'student_felicitation',
                'image_path' => 'assets/images/community.jpeg',
                'sort_order' => 1,
            ],
            [
                'title' => ['mr' => 'अक्षरस्पर्श विद्यालय व इतर संस्थांना सहाय्य', 'en' => 'Support to Aksharsparsh School & Partner Homes'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/volunteer-work.jpeg',
                'sort_order' => 2,
            ],
            [
                'title' => ['mr' => 'समविचारी सामाजिक संस्थांच्या मान्यवरांच्या भेटी', 'en' => 'Visits with Like-Minded Social Leaders'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/children-rehab.jpeg',
                'sort_order' => 3,
            ],
            [
                'title' => ['mr' => 'वृत्तपत्र कात्रण — अंकलिपी विशेषांक', 'en' => 'Newspaper Clipping — Ankalipi Feature'],
                'category_key' => 'other',
                'image_path' => 'assets/images/gallery/other/ankalipi-newspaper-clipping.jpeg',
                'sort_order' => 4,
            ],
            [
                'title' => ['mr' => 'सार्थक मुलांचे वसतिगृह, आंबळे येथे धान्य वाटप', 'en' => 'Ration Distribution at Sarthak Boys Hostel, Amble'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/sarthak-vasatigruh-ration-aid-1.jpeg',
                'sort_order' => 5,
            ],
            [
                'title' => ['mr' => 'सार्थक मुलांचे वसतिगृह, आंबळे येथे जीवनावश्यक वस्तू सहाय्य', 'en' => 'Essential Supplies Aid at Sarthak Boys Hostel, Amble'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/sarthak-vasatigruh-ration-aid-2.jpeg',
                'sort_order' => 6,
            ],
            [
                'title' => ['mr' => 'अक्षरस्पर्श निवासी विद्यालयास घरगुती उपकरणे सहाय्य', 'en' => 'Home Appliances Aid to Aksharsparsh Residential School'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/aksharsparsh-appliances-aid.jpeg',
                'sort_order' => 7,
            ],
            [
                'title' => ['mr' => 'अक्षरस्पर्श विद्यालयाच्या कार्यालयात सदिच्छा भेट', 'en' => 'Office Visit at Aksharsparsh Residential School'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/aksharsparsh-office-visit.jpeg',
                'sort_order' => 8,
            ],
            [
                'title' => ['mr' => 'अक्षरस्पर्श विद्यालयातील पदाधिकाऱ्यांशी चर्चा', 'en' => 'Meeting with Aksharsparsh School Representatives'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/aksharsparsh-team-meeting.jpeg',
                'sort_order' => 9,
            ],
            [
                'title' => ['mr' => 'अक्षरस्पर्श निवासी विद्यालयाचे आभार पत्र', 'en' => 'Acknowledgement Letter from Aksharsparsh School'],
                'category_key' => 'other',
                'image_path' => 'assets/images/gallery/other/aksharsparsh-acknowledgement-letter.jpeg',
                'sort_order' => 10,
            ],
            [
                'title' => ['mr' => 'अक्षरस्पर्श संचलित निवासी मतिमंद विद्यालय फलक', 'en' => 'Aksharsparsh Residential School Signboard'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/aksharsparsh-school-board.jpeg',
                'sort_order' => 11,
            ],
            [
                'title' => ['mr' => 'संस्थेसाठी घरगुती गिरणी (आटा चक्की) मदत', 'en' => 'Domestic Flour Mill Donation to Partner Institution'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/flour-mill-donation-1.jpeg',
                'sort_order' => 12,
            ],
            [
                'title' => ['mr' => 'दान केलेल्या आटा चक्कीची पाहणी', 'en' => 'Inspection of Donated Flour Mill Unit'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/flour-mill-donation-2.jpeg',
                'sort_order' => 13,
            ],
            [
                'title' => ['mr' => 'मान्यवरांच्या उपस्थितीत आटा चक्की सुपूर्द', 'en' => 'Flour Mill Handover with Volunteers'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/flour-mill-donation-3.jpeg',
                'sort_order' => 14,
            ],
            [
                'title' => ['mr' => 'साई गुरु सेवा संस्था येथे विद्यार्थिनींसोबत आटा चक्की मदत', 'en' => 'Flour Mill Aid for Beneficiaries at Sai Guru Seva Sanstha'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/sai-guru-sanstha-flour-mill-1.jpeg',
                'sort_order' => 15,
            ],
            [
                'title' => ['mr' => 'साई गुरु सेवा संस्था पुणे येथे यंत्रसामुग्री हस्तांतरण', 'en' => 'Equipment Handover at Sai Guru Seva Sanstha, Pune'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/sai-guru-sanstha-flour-mill-2.jpeg',
                'sort_order' => 16,
            ],
            [
                'title' => ['mr' => 'साई गुरु सेवा संस्था पुणे — पंधरा हजार रुपये देणगी पावती', 'en' => 'Donation Receipt from Sai Guru Seva Sanstha, Pune'],
                'category_key' => 'other',
                'image_path' => 'assets/images/gallery/other/sai-guru-seva-sanstha-receipt.jpeg',
                'sort_order' => 17,
            ],
            [
                'title' => ['mr' => 'सामाजिक संस्थेस आर्थिक व साहित्य मदत सुपूर्द', 'en' => 'Financial & Material Aid Handover to Social Organization'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/institutional-aid-handover-1.jpeg',
                'sort_order' => 18,
            ],
            [
                'title' => ['mr' => 'सहयोगी संस्थेच्या प्रतिनिधीकडे धनादेश सुपूर्द', 'en' => 'Cheque Handover to Partner Institution Representative'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/institutional-aid-handover-2.jpeg',
                'sort_order' => 19,
            ],
            [
                'title' => ['mr' => 'संस्था प्रतिनिधीकडे मदत निधी सुपूर्द', 'en' => 'Aid Fund Handover to Institution Representative'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/institutional-aid-handover-3.jpeg',
                'sort_order' => 20,
            ],
            [
                'title' => ['mr' => 'सहयोगी सामाजिक संस्थेतील कार्यकर्त्यांसोबत सदिच्छा भेट', 'en' => 'Group Visit with Partner Social Organization Team'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/partner-sanstha-group-visit.jpeg',
                'sort_order' => 21,
            ],
            [
                'title' => ['mr' => 'संस्थेच्या उपक्रमासाठी धनादेश वितरण', 'en' => 'Cheque Distribution for Institutional Welfare'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/institutional-aid-handover-4.jpeg',
                'sort_order' => 22,
            ],
            [
                'title' => ['mr' => 'आपुलकी परिवारातर्फे सहयोगी संस्थेस भेटवस्तू व मदत', 'en' => 'Support & Gift Handover by Aapulki Parivar'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/institutional-aid-handover-5.jpeg',
                'sort_order' => 23,
            ],
            [
                'title' => ['mr' => 'ज्ञानगंगोत्री मतिमंद मुलांची निवासी शाळा, धायरी फलक', 'en' => 'Dnyangangotri Residential School Signboard, Dhayari'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/dnyangangotri-school-board.jpeg',
                'sort_order' => 24,
            ],
            [
                'title' => ['mr' => 'ज्ञानगंगोत्री निवासी शाळेतील विद्यार्थ्यांना जीवनावश्यक साहित्य वाटप', 'en' => 'Essential Supplies Distribution at Dnyangangotri School'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/dnyangangotri-ration-distribution-1.jpeg',
                'sort_order' => 25,
            ],
            [
                'title' => ['mr' => 'ज्ञानगंगोत्री शाळेच्या विश्वस्तांकडे मदत निधी सुपूर्द', 'en' => 'Aid Handover with Dnyangangotri School Trustees'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/dnyangangotri-cheque-handover-1.jpeg',
                'sort_order' => 26,
            ],
            [
                'title' => ['mr' => 'ज्ञानगंगोत्री शाळेच्या पदाधिकाऱ्यांसमवेत सदिच्छा भेट', 'en' => 'Visit with Dnyangangotri School Committee Members'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/dnyangangotri-cheque-handover-2.jpeg',
                'sort_order' => 27,
            ],
            [
                'title' => ['mr' => 'ज्ञानगंगोत्री वसतिगृहातील विद्यार्थ्यांशी संवाद व मदत', 'en' => 'Interaction & Aid with Dnyangangotri Hostel Students'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/dnyangangotri-ration-distribution-2.jpeg',
                'sort_order' => 28,
            ],
            [
                'title' => ['mr' => 'ज्ञानगंगोत्री शाळेत विद्यार्थ्यांना धान्य व खाऊ वाटप', 'en' => 'Ration & Refreshments Distribution at Dnyangangotri School'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/dnyangangotri-ration-distribution-3.jpeg',
                'sort_order' => 29,
            ],
            [
                'title' => ['mr' => 'आधार मूकबधिर विद्यालयातील विद्यार्थ्याचा सत्कार व साहित्य वाटप', 'en' => 'Student Felicitation & Kit Distribution at Aadhar Mukbadhir Vidyalaya'],
                'category_key' => 'student_felicitation',
                'image_path' => 'assets/images/gallery/student_felicitation/aadhar-mukbadhir-student-kit-1.jpeg',
                'sort_order' => 30,
            ],
            [
                'title' => ['mr' => 'आधार मूकबधिर विद्यालयातील विद्यार्थिनीस शैक्षणिक भेट', 'en' => 'Educational Gift to Student at Aadhar Mukbadhir Vidyalaya'],
                'category_key' => 'student_felicitation',
                'image_path' => 'assets/images/gallery/student_felicitation/aadhar-mukbadhir-student-kit-2.jpeg',
                'sort_order' => 31,
            ],
            [
                'title' => ['mr' => 'विद्यार्थ्यांसाठी शैक्षणिक व स्टेशनरी साहित्य संच', 'en' => 'Educational & Stationery Kit for Students'],
                'category_key' => 'education',
                'image_path' => 'assets/images/gallery/education/educational-stationery-kit.jpeg',
                'sort_order' => 32,
            ],
            [
                'title' => ['mr' => 'आधार मूकबधिर विद्यालयातील विद्यार्थी व शिक्षकांसोबत छायाचित्र', 'en' => 'Group Photo with Students & Teachers at Aadhar Mukbadhir Vidyalaya'],
                'category_key' => 'education',
                'image_path' => 'assets/images/gallery/education/aadhar-mukbadhir-group.jpeg',
                'sort_order' => 33,
            ],
            [
                'title' => ['mr' => 'गरजू महिलेस धान्य व किराणा साहित्य मदत', 'en' => 'Ration & Grocery Aid to Needy Woman'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/ration-aid-women-1.jpeg',
                'sort_order' => 34,
            ],
            [
                'title' => ['mr' => 'ज्येष्ठ महिलेस जीवनोपयोगी धान्य वाटप', 'en' => 'Essential Grain Kit Provided to Senior Woman'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/ration-aid-women-2.jpeg',
                'sort_order' => 35,
            ],
            [
                'title' => ['mr' => 'गरजू कुटुंबास तांदूळ व धान्य मदत', 'en' => 'Rice & Ration Support to Beneficiary Family'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/ration-aid-women-3.jpeg',
                'sort_order' => 36,
            ],
            [
                'title' => ['mr' => 'वयोवृद्ध आजींना धान्य पोते सुपूर्द', 'en' => 'Grain Sack Handed Over to Elderly Woman'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/ration-aid-women-4.jpeg',
                'sort_order' => 37,
            ],
            [
                'title' => ['mr' => 'स्वामीनिवास वृद्धाश्रम मुख्य सभागृह', 'en' => 'Swaminiwas Vruddhashram Main Hall'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/swaminiwas-vruddhashram-hall.jpeg',
                'sort_order' => 38,
            ],
            [
                'title' => ['mr' => 'स्वामीनिवास वृद्धाश्रमासाठी धान्य व किराणा साठा', 'en' => 'Ration & Grocery Supplies Donated to Swaminiwas'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/swaminiwas-ration-supplies.jpeg',
                'sort_order' => 39,
            ],
            [
                'title' => ['mr' => 'स्वामीनिवास वृद्धाश्रमातील ज्येष्ठ रहिवासी कक्ष', 'en' => 'Senior Residents Ward at Swaminiwas Vruddhashram'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/swaminiwas-residents-ward.jpeg',
                'sort_order' => 40,
            ],
            [
                'title' => ['mr' => 'वृद्धाश्रमासाठी खरेदी केलेल्या धान्य साहित्याची यादी व बिल', 'en' => 'Grocery & Ration Purchase Bill for Old Age Home'],
                'category_key' => 'other',
                'image_path' => 'assets/images/gallery/other/swaminiwas-grocery-bill.jpeg',
                'sort_order' => 41,
            ],
            [
                'title' => ['mr' => 'स्वामीनिवास वृद्धाश्रम येथे आपुलकी परिवाराची भेट व सन्मान', 'en' => 'Aapulki Parivar Visit & Felicitation at Swaminiwas Vruddhashram'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/swaminiwas-team-visit.jpeg',
                'sort_order' => 42,
            ],
            [
                'title' => ['mr' => 'खेड तालुका पत्रकार संघ कार्यक्रमात सत्कार', 'en' => 'Felicitation at Khed Taluka Patrakar Sangh Program'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/khed-patrakar-sangh-felicitation-1.jpeg',
                'sort_order' => 43,
            ],
            [
                'title' => ['mr' => 'खेड तालुका पत्रकार संघ सामाजिक उपक्रम — उपस्थित नागरिक', 'en' => 'Audience at Khed Taluka Patrakar Sangh Social Event'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/khed-patrakar-sangh-event-1.jpeg',
                'sort_order' => 44,
            ],
            [
                'title' => ['mr' => 'खेड तालुका पत्रकार संघ मंचावर मार्गदर्शन', 'en' => 'Stage Address at Khed Taluka Patrakar Sangh Event'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/khed-patrakar-sangh-event-2.jpeg',
                'sort_order' => 45,
            ],
            [
                'title' => ['mr' => 'कार्यक्रमात मान्यवरांचा पुष्पगुच्छ देऊन सत्कार', 'en' => 'Guest Felicitation at Community Program'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/khed-patrakar-sangh-felicitation-2.jpeg',
                'sort_order' => 46,
            ],
            [
                'title' => ['mr' => 'गरजू कुटुंबांसाठी तयार केलेला धान्य व किराणा साठा', 'en' => 'Stockpile of Ration Bags Prepared for Distribution'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/ration-bags-stockpile.jpeg',
                'sort_order' => 47,
            ],
            [
                'title' => ['mr' => 'कार्यक्रमात महिला लाभार्थींना किराणा संच वाटप', 'en' => 'Grocery Kit Distribution to Women Beneficiaries at Event'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/khed-patrakar-sangh-felicitation-3.jpeg',
                'sort_order' => 48,
            ],
            [
                'title' => ['mr' => 'खेड तालुका पत्रकार संघ कार्यक्रमातील प्रमुख पाहुणे', 'en' => 'Dignitaries on Stage at Khed Taluka Patrakar Sangh'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/khed-patrakar-sangh-event-3.jpeg',
                'sort_order' => 49,
            ],
            [
                'title' => ['mr' => 'सामाजिक कार्यक्रमात मान्यवरांचे मनोगत', 'en' => 'Speech at Social Welfare Gathering'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/khed-patrakar-sangh-event-4.jpeg',
                'sort_order' => 50,
            ],
            [
                'title' => ['mr' => 'सेवा केंद्रातील रहिवाशासोबत आपुलकीची भेट', 'en' => 'Warm Visit with Resident at Care Home'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/care-home-resident-visit.jpeg',
                'sort_order' => 51,
            ],
            [
                'title' => ['mr' => 'सेवा केंद्रास तांदूळ व तेल डबे मदत', 'en' => 'Rice Sacks & Cooking Oil Aid to Care Center'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/care-home-ration-supplies.jpeg',
                'sort_order' => 52,
            ],
            [
                'title' => ['mr' => 'सेवा केंद्रातील रहिवाशांशी संवाद', 'en' => 'Interaction with Care Center Residents'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/care-home-residents-hall.jpeg',
                'sort_order' => 53,
            ],
            [
                'title' => ['mr' => 'संस्थेच्या कार्यालयात सेवा कार्याबाबत चर्चा', 'en' => 'Planning Meeting at Care Center Office'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/care-home-office-meeting.jpeg',
                'sort_order' => 54,
            ],
            [
                'title' => ['mr' => 'समविचारी ज्येष्ठ सामाजिक कार्यकर्त्यांची सदिच्छा भेट', 'en' => 'Visit with Senior Social Leaders'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/social-leaders-visit-1.jpeg',
                'sort_order' => 55,
            ],
            [
                'title' => ['mr' => 'सामाजिक क्षेत्रातील मान्यवरांसमवेत स्नेहभेट', 'en' => 'Courtesy Visit with Community Elders & Supporters'],
                'category_key' => 'community_visits',
                'image_path' => 'assets/images/gallery/community_visits/social-leaders-visit-2.jpeg',
                'sort_order' => 56,
            ],
            [
                'title' => ['mr' => 'गरजू महिलेस अत्यावश्यक मदत संच वाटप', 'en' => 'Essential Relief Kit Distribution to Woman'],
                'category_key' => 'other',
                'image_path' => 'assets/images/gallery/other/community-relief-distribution-1.jpeg',
                'sort_order' => 57,
            ],
            [
                'title' => ['mr' => 'वितरणासाठी तयार केलेले खाद्य व मदत संच', 'en' => 'Packed Food & Relief Kits Ready for Distribution'],
                'category_key' => 'other',
                'image_path' => 'assets/images/gallery/other/community-relief-kit-pack.jpeg',
                'sort_order' => 58,
            ],
            [
                'title' => ['mr' => 'वस्तीतील गरजू नागरिकांना मदत संच वितरण', 'en' => 'Community Relief Kit Distribution Drive'],
                'category_key' => 'other',
                'image_path' => 'assets/images/gallery/other/community-relief-distribution-2.jpeg',
                'sort_order' => 59,
            ],
            [
                'title' => ['mr' => 'शालेय विद्यार्थ्यांना शैक्षणिक व खाऊ संच वाटप', 'en' => 'School Children Receiving Kits & Refreshments'],
                'category_key' => 'education',
                'image_path' => 'assets/images/gallery/education/school-children-kit-distribution.jpeg',
                'sort_order' => 60,
            ],
            [
                'title' => ['mr' => 'आपुलकी परिवार पुणे — वार्षिक कार्यक्रमातील समूह छायाचित्र', 'en' => 'Aapulki Parivar Pune Group Photo at Event Venue'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/aapulki-parivar-venue-group.jpeg',
                'sort_order' => 61,
            ],
            [
                'title' => ['mr' => 'सामाजिक संमेलनास उपस्थित नागरिक व कुटुंबीय', 'en' => 'Audience at Community Gathering'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/community-gathering-audience-1.jpeg',
                'sort_order' => 62,
            ],
            [
                'title' => ['mr' => 'संस्कृती व सामाजिक मेळाव्यातील महिला सहभाग', 'en' => 'Women Participants at Community Cultural Program'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/community-gathering-audience-2.jpeg',
                'sort_order' => 63,
            ],
            [
                'title' => ['mr' => 'कार्यक्रमास उपस्थित ज्येष्ठ नागरिक व श्रोते', 'en' => 'Senior Citizens & Guests at Annual Gathering'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/community-gathering-audience-3.jpeg',
                'sort_order' => 64,
            ],
            [
                'title' => ['mr' => 'वर्धमान प्रतिष्ठान, शिवाजीनगर पुणे येथे मनोगत', 'en' => 'Address at Vardhaman Pratishthan, Shivajinagar Pune'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/vardhaman-pratishthan-speech.jpeg',
                'sort_order' => 65,
            ],
            [
                'title' => ['mr' => 'मानव-मिलन सामाजिक उपक्रमातील समूह छायाचित्र', 'en' => 'Group Photo at Manav-Milan Social Program'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/manav-milan-program-1.jpeg',
                'sort_order' => 66,
            ],
            [
                'title' => ['mr' => 'मानव-मिलन कार्यक्रमात मान्यवरांचा शाल देऊन सत्कार', 'en' => 'Felicitation Ceremony at Manav-Milan Program'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/manav-milan-program-2.jpeg',
                'sort_order' => 67,
            ],
            [
                'title' => ['mr' => 'मानव-मिलन कार्यक्रमातील सत्कार व मान्यवर', 'en' => 'Dignitaries Honored at Manav-Milan Event'],
                'category_key' => 'events',
                'image_path' => 'assets/images/gallery/events/manav-milan-program-3.jpeg',
                'sort_order' => 68,
            ],
            [
                'title' => ['mr' => 'ग्रामीण शाळेसाठी बोअरवेल व पाणीपुरवठा प्रकल्प लोकार्पण', 'en' => 'Rural School Borewell & Water Project Inauguration'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/rural-school-borewell-project-1.jpeg',
                'sort_order' => 69,
            ],
            [
                'title' => ['mr' => 'नवीन बोअरवेल पाणीपुरवठा सुरू करताना ग्रामस्थ व विद्यार्थी', 'en' => 'Testing Newly Installed Borewell Water Supply at School'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/rural-school-borewell-project-2.jpeg',
                'sort_order' => 70,
            ],
            [
                'title' => ['mr' => 'बोअरवेल, मोटार व पाणीपुरवठा प्रकल्प देणगीदार नामफलक', 'en' => 'Borewell & Water Project Donor Commemoration Plaque'],
                'category_key' => 'institutional_aid',
                'image_path' => 'assets/images/gallery/institutional_aid/rural-school-borewell-plaque.jpeg',
                'sort_order' => 71,
            ],
            [
                'title' => ['mr' => 'ग्रामीण जिल्हा परिषद शाळेतील विद्यार्थी व शिक्षक', 'en' => 'Rural School Students & Teachers Group Photo'],
                'category_key' => 'education',
                'image_path' => 'assets/images/gallery/education/rural-school-students-group.jpeg',
                'sort_order' => 72,
            ],
        ];

        foreach ($items as $item) {
            GalleryItem::updateOrCreate(
                ['image_path' => $item['image_path']],
                [
                    'title' => $item['title'],
                    'category' => $categories[$item['category_key']] ?? ['mr' => 'इतर उपक्रम', 'en' => 'Other Activities'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
