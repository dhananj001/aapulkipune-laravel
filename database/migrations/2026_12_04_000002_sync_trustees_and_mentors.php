<?php

use App\Models\Trustee;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $existingPhotos = Trustee::all()
            ->filter(fn (Trustee $t) => !empty($t->photo_path))
            ->mapWithKeys(fn (Trustee $t) => [$t->rawT('name', 'mr') => $t->photo_path])
            ->all();

        $members = [
            // Executive Committee (कार्यकारी मंडळ)
            [
                'match' => ['श्री. मनोज नारायण दांडेकर', 'श्री. मनोज दांडेकर'],
                'name' => ['mr' => 'श्री. मनोज दांडेकर', 'en' => 'Shri Manoj Dandekar'],
                'role' => ['mr' => 'संस्थापक अध्यक्ष', 'en' => 'Founder President'],
                'note' => ['mr' => 'माजी सुधारगृह विद्यार्थी व सामाजिक कार्यकर्ते', 'en' => 'Remand Home Alumnus & Social Worker'],
                'initials' => 'MD',
                'type' => 'governing_body',
                'sort_order' => 1,
            ],
            [
                'match' => ['श्री. राजेंद्र व्यंकटेश बेलवलकर'],
                'name' => ['mr' => 'श्री. राजेंद्र व्यंकटेश बेलवलकर', 'en' => 'Shri Rajendra Vyankatesh Belwalkar'],
                'role' => ['mr' => 'सचिव', 'en' => 'Secretary'],
                'note' => ['mr' => 'माजी बालगृह विद्यार्थी व संघटक', 'en' => 'Children’s Home Alumnus & Organizer'],
                'initials' => 'RB',
                'type' => 'governing_body',
                'sort_order' => 2,
            ],
            [
                'match' => ['सौ. मेधा राजेंद्र बेलवलकर'],
                'name' => ['mr' => 'सौ. मेधा राजेंद्र बेलवलकर', 'en' => 'Smt. Medha Rajendra Belwalkar'],
                'role' => ['mr' => 'खजिनदार', 'en' => 'Treasurer'],
                'note' => ['mr' => 'आर्थिक नियोजन व व्यवस्थापन', 'en' => 'Financial Planning & Administration'],
                'initials' => 'MB',
                'type' => 'governing_body',
                'sort_order' => 3,
            ],
            [
                'match' => ['सौ. सुनिता अंकुश तिकोने'],
                'name' => ['mr' => 'सौ. सुनिता अंकुश तिकोने', 'en' => 'Smt. Sunita Ankush Tikone'],
                'role' => ['mr' => 'सदस्य', 'en' => 'Member'],
                'note' => ['mr' => 'बालकल्याण व महिला समन्वय', 'en' => 'Child Welfare & Women’s Coordination'],
                'initials' => 'ST',
                'type' => 'governing_body',
                'sort_order' => 4,
            ],
            [
                'match' => ['श्रीमती अश्विनी नायर'],
                'name' => ['mr' => 'श्रीमती अश्विनी नायर', 'en' => 'Smt. Ashwini Nair'],
                'role' => ['mr' => 'सदस्य', 'en' => 'Member'],
                'note' => ['mr' => 'कार्यकारी मंडळ सदस्य', 'en' => 'Executive Committee Member'],
                'initials' => 'AN',
                'type' => 'governing_body',
                'sort_order' => 5,
            ],
            [
                'match' => ['श्री. भीमराव लहू नाईक', 'श्री. भिमराव लहू नाईक'],
                'name' => ['mr' => 'श्री. भिमराव लहू नाईक', 'en' => 'Shri Bhimrao Lahu Naik'],
                'role' => ['mr' => 'सदस्य', 'en' => 'Member'],
                'note' => ['mr' => 'कार्यकारी मंडळ सदस्य', 'en' => 'Executive Committee Member'],
                'initials' => 'BN',
                'type' => 'governing_body',
                'sort_order' => 6,
            ],
            [
                'match' => ['श्री. बाबू कांचन बोस'],
                'name' => ['mr' => 'श्री. बाबू कांचन बोस', 'en' => 'Shri Babu Kanchan Bose'],
                'role' => ['mr' => 'सदस्य', 'en' => 'Member'],
                'note' => ['mr' => 'कार्यकारी मंडळ सदस्य', 'en' => 'Executive Committee Member'],
                'initials' => 'BB',
                'type' => 'governing_body',
                'sort_order' => 7,
            ],
            // Chief Mentors (प्रमुख मार्गदर्शक)
            [
                'match' => ['डॉ. सुनीलकुमार लवटे'],
                'name' => ['mr' => 'डॉ. सुनीलकुमार लवटे', 'en' => 'Dr. Sunilkumar Lavate'],
                'role' => ['mr' => '', 'en' => ''],
                'note' => ['mr' => '', 'en' => ''],
                'initials' => null,
                'type' => 'pillar',
                'sort_order' => 1,
            ],
            [
                'match' => ['सौ. इंदुमती जोंधळे'],
                'name' => ['mr' => 'सौ. इंदुमती जोंधळे', 'en' => 'Smt. Indumati Jondhale'],
                'role' => ['mr' => '', 'en' => ''],
                'note' => ['mr' => '', 'en' => ''],
                'initials' => null,
                'type' => 'pillar',
                'sort_order' => 2,
            ],
            [
                'match' => ['श्री. विजय फळणीकर'],
                'name' => ['mr' => 'श्री. विजय फळणीकर', 'en' => 'Shri Vijay Phalanikar'],
                'role' => ['mr' => '', 'en' => ''],
                'note' => ['mr' => '', 'en' => ''],
                'initials' => null,
                'type' => 'pillar',
                'sort_order' => 3,
            ],
        ];

        $allExisting = Trustee::all();

        foreach ($members as $data) {
            $found = $allExisting->first(function (Trustee $t) use ($data) {
                return in_array($t->rawT('name', 'mr'), $data['match'], true);
            });

            $photoPath = null;
            foreach ($data['match'] as $m) {
                if (isset($existingPhotos[$m])) {
                    $photoPath = $existingPhotos[$m];
                    break;
                }
            }

            $attrs = [
                'name' => $data['name'],
                'role' => $data['role'],
                'note' => $data['note'],
                'initials' => $data['initials'],
                'type' => $data['type'],
                'sort_order' => $data['sort_order'],
                'is_active' => true,
            ];

            if ($photoPath) {
                $attrs['photo_path'] = $photoPath;
            }

            if ($found) {
                $found->update($attrs);
            } else {
                Trustee::create($attrs);
            }
        }
    }

    public function down(): void
    {
        // Non-destructive data sync migration
    }
};

