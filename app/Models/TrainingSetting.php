<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TrainingSetting extends Model
{
    use HasFactory;

    protected $table = 'training_settings';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'is_active',
        'hero_kicker',
        'hero_title',
        'hero_subtitle',
        'hero_breadcrumb_label',
        'breadcrumb_image',
        'intro_is_active',
        'intro_kicker',
        'intro_title',
        'intro_description',
        'intro_highlights',
        'recent_section_is_active',
        'recent_section_kicker',
        'recent_section_title',
        'recent_section_subtitle',
        'outside_section_is_active',
        'outside_section_kicker',
        'outside_section_title',
        'outside_section_description',
        'outside_highlights',
        'long_programmes_title',
        'internships_section_is_active',
        'internships_section_kicker',
        'internships_section_title',
        'internships_section_description',
        'early_section_is_active',
        'early_section_kicker',
        'early_section_title',
        'early_highlights',
        'mfm_workshops_title',
        'mfm_workshops_facilitators',
        'mfm_workshops_batches',
        'online_section_is_active',
        'online_section_kicker',
        'online_section_title',
        'online_section_subtitle',
        'online_empty_message',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'intro_is_active' => 'boolean',
            'intro_highlights' => 'array',
            'recent_section_is_active' => 'boolean',
            'outside_section_is_active' => 'boolean',
            'outside_highlights' => 'array',
            'internships_section_is_active' => 'boolean',
            'early_section_is_active' => 'boolean',
            'early_highlights' => 'array',
            'mfm_workshops_batches' => 'array',
            'online_section_is_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        $setting = static::query()->first();

        if ($setting) {
            return $setting;
        }

        return static::query()->create(static::defaults());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'is_active' => true,
            'hero_kicker' => 'Capacity Building & Growth',
            'hero_title' => 'Trainings & Professional Development',
            'hero_subtitle' => null,
            'hero_breadcrumb_label' => 'Trainings & Professional Development',
            'breadcrumb_image' => null,

            'intro_is_active' => true,
            'intro_kicker' => 'CONTINUOUS LEARNING',
            'intro_title' => 'Learning Is Not Only For Children',
            'intro_description' => 'At Mehnaz Fatima Foundation (MFF), learning is not only for children. Since its early years, the organization has invested in the professional development of its teachers, rehabilitation team, management and parents. This has included long and short courses outside Gilgit, internships, local workshops and regular sessions on campus.',
            'intro_highlights' => [
                ['value' => '22+ Staff', 'label' => 'Trained down-country by 2007 (+9 in training)'],
                ['value' => '11 Internships', 'label' => 'Teachers hosted at ISOI Islamabad'],
                ['value' => 'Campus & Partners', 'label' => 'Regular workshops with AKU-EB, PSL & experts'],
                ['value' => 'Local Impact', 'label' => 'Montessori & inclusive education workshops in Gilgit'],
            ],

            'recent_section_is_active' => true,
            'recent_section_kicker' => '01 • ON CAMPUS & PARTNERSHIPS',
            'recent_section_title' => 'Recent Sessions at MFF',
            'recent_section_subtitle' => 'Regular campus workshops led by MFF specialists alongside collaborative sessions with guest experts and partner institutions.',

            'outside_section_is_active' => true,
            'outside_section_kicker' => '02 • NATIONAL INSTITUTIONS',
            'outside_section_title' => 'Training Outside Gilgit (Past Years)',
            'outside_section_description' => 'When the Mehnaz Fatima Educational & Welfare Organization (MFEWO) began, no one in Gilgit was trained in early childhood education or in the education of persons with disabilities. Staff development therefore became its first priority. By 2007, 22 staff had been trained at institutions down-country and 9 more were in training.',
            'outside_highlights' => [
                ['label' => 'Montessori', 'details' => 'Long courses (8) and short courses (5)'],
                ['label' => 'Primary & Special Education', 'details' => 'Primary education (6) and teaching children with disabilities (6)'],
                ['label' => 'Aga Khan University', 'details' => 'Early childhood education (5), inclusive education (2), human development (2)'],
                ['label' => 'Therapy', 'details' => 'One staff member on a long course in Karachi; one in training in speech therapy'],
                ['label' => 'Amin Maktab Centre, Lahore', 'details' => '2 staff trained for the Special Education Centre, with 2 more planned in 2007'],
                ['label' => 'Short-term opportunities', 'details' => '12 staff'],
            ],
            'long_programmes_title' => 'Long training programmes (usually 9 to 12 months)',

            'internships_section_is_active' => true,
            'internships_section_kicker' => '03 • TEACHER INTERNSHIPS',
            'internships_section_title' => "Teachers' Experiences: Internships at ISOI",
            'internships_section_description' => 'For several years the International School of Islamabad (ISOI) welcomed our teachers as interns, giving them the chance to observe experienced teachers in an American-based international school. The points below summarise what each teacher shared.',

            'early_section_is_active' => true,
            'early_section_kicker' => '04 • LOCAL FOUNDATIONS',
            'early_section_title' => 'Early Training and Workshops in Gilgit',
            'early_highlights' => [
                ['text' => 'Workshops on Early Childhood Education, the Montessori Method and Teaching Methodology, with trainers from the Pakistan Montessori Association, the Montessori Teachers Training Centre and Voluntary Services Overseas (VSO).'],
                ['text' => "Montessori training by Mrs. Arifa Saifie and Mrs. Farida Fazal (May 2003), and an art workshop by Ms. Stephanie O'Connor."],
                ['text' => 'Local training of Montessori assistants: 11 then employed, and at least 9 more who later moved elsewhere. One staff member was also being trained locally in physiotherapy.'],
                ['text' => 'The Gilgit Educational and Rehabilitation Centre (GERC) trained 3 staff for the Community Interventions for Children with Disabilities (CICD) Project.'],
            ],
            'mfm_workshops_title' => 'Workshops by MFM staff for teachers and mothers: Montessori Methodology',
            'mfm_workshops_facilitators' => 'Ms. Zulaikha, Ms. Shaista, Ms. Rukhsana Safdar, Ms. Shabo Rani, Ms. Dilshad Bano and Ms. Naheed Akhtar.',
            'mfm_workshops_batches' => [
                [
                    'period' => 'March to June 2009',
                    'attendees' => 'Ms. Bibi Niazaib, Ms. Shahmina, Ms. Farhana, Ms. Jamila, Ms. Nasreen and Ms. Shakeela.',
                ],
                [
                    'period' => 'September to December 2009',
                    'attendees' => 'Ms. Naseem Begum, Ms. Fozia, Ms. Rehana, Ms. Shakeela Alam, Ms. Roshan Numa and Ms. Afsana.',
                ],
            ],

            'online_section_is_active' => true,
            'online_section_kicker' => '05 • VIRTUAL LEARNING',
            'online_section_title' => 'Online Trainings & Sessions',
            'online_section_subtitle' => 'Interactive virtual workshops, webinars, and remote professional development sessions connecting MFF staff with global educators and specialists.',
            'online_empty_message' => 'Details to be added.',
        ];
    }

    /**
     * Public URL for the breadcrumb/hero background photo.
     */
    public function breadcrumbImageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $image = $this->breadcrumb_image;

            if (filled($image)) {
                if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
                    return $image;
                }

                if (Storage::disk('public')->exists($image)) {
                    return Storage::disk('public')->url($image);
                }

                if (file_exists(public_path($image))) {
                    return asset($image);
                }

                return Storage::disk('public')->url($image);
            }

            return asset('images/default-breadcrum.jpg');
        });
    }
}
