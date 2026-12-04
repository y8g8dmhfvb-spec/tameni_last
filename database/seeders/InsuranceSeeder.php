<?php

namespace Database\Seeders;

use App\Models\Insurance;
use App\Models\InsuranceBenefit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InsuranceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ============================================================================
        // ============================= Insurance Section ============================
        // ============================================================================
        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/MedGulf.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 1,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/AlRajhi.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 2,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 2,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 2,
            'benefit_title' => 'المساعدة على الطريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 2,
            'benefit_title' => 'تغطية ضد كسر الزجاج والحرائق والسرقة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 2,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);

        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/Sagr.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 3,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/SAICO.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 4,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 4,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق فقط',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 4,
            'benefit_title' => 'تغطية الحوادث الشخصية للركاب فقط',
        ]);
        
        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/AICC.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 5,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/ACIG.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 6,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 6,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق فقط',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 6,
            'benefit_title' => 'تغطية الحوادث الشخصية للركاب والركاب',
        ]);

        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/TUIC.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 7,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 7,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق فقط',
        ]);

        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/GGI.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 8,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 8,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق فقط',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 8,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 8,
            'benefit_title' => 'المساعدة على الطريق',
        ]);
        
        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/GulfUnion.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 9,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/Walaa.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 10,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        
        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/Buruj.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 11,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        
        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/Malath.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 12,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 12,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق فقط',
        ]);
        
        Insurance::create([
            'insurance_type' => 1, // 1 => ضد الغير
            'image' => 'style_files/frontend/img/partner/Salama.svg',
            'price' => rand(300, 1500),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 13,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        // 14. التعاونية - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/Tawuniya.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق',
        ]);

        // 15. ولاء للتكافل - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/Aljazira-Takaful.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        // 16. الأهلية - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/SaudiEnaya.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'المساعدة على الطريق',
        ]);

        // 17. سند - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/UCA.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        // 18. الدرع العربي - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/ArabianShield.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق',
        ]);

        // 19. أمانة - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/Amana.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);

        // 20. سلامة للتكافل - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/Wataniya.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 20,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        // 21. الاتحاد التجاري - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/AXA.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق',
        ]);

        // 22. بوبا العربية - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/Allianz.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 22,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);

        // 23. ميدغلف للتكافل - تأمين ضد الغير
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/MedGulf.svg',
            'price' => rand(300, 1500),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'المساعدة على الطريق',
        ]);

        // ============================================================================
        // =========================== التأمين الشامل (Comprehensive) ================
        // ============================================================================

        // 1. ميدغلف - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/MedGulf.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 24,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'تغطية الأضرار الشاملة للمركبة ضد الحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'تغطية الحرائق والكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'تغطية كسر الزجاج الأمامي',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'المساعدة على الطريق على مدار الساعة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 14,
            'benefit_title' => 'سيارة بديلة عند الإصلاح (حتى 30 يوم)',
        ]);

        // 2. الراجحي - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/AlRajhi.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'تغطية شاملة ضد جميع أنواع الحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'تغطية الكوارث الطبيعية والفيضانات',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'إصلاح في الوكالة المعتمدة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'سيارة بديلة لمدة 14 يوم',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 15,
            'benefit_title' => 'المساعدة الفنية على الطريق',
        ]);

        // 3. الصقر - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/Sagr.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'تغطية الأضرار الشاملة للمركبة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'تغطية السرقة الكلية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'تغطية الحريق والكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'كسر الزجاج والمرايا',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 16,
            'benefit_title' => 'المساعدة على الطريق',
        ]);

        // 4. العربية - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/SAICO.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'تغطية شاملة ضد الحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'تغطية كسر الزجاج',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'سيارة بديلة عند الإصلاح',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 17,
            'benefit_title' => 'إصلاح في الوكالة أو ورشة معتمدة',
        ]);

        // 5. ليفا - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/AICC.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'تغطية شاملة للأضرار',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'تغطية الحريق والانفجار',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 18,
            'benefit_title' => 'المساعدة على الطريق 24/7',
        ]);

        // 6. ACIG - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/ACIG.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'تغطية الحوادث الشاملة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'تغطية كسر الزجاج والمرايا',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'سيارة بديلة لمدة 21 يوم',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 19,
            'benefit_title' => 'المساعدة الفنية على الطريق',
        ]);

        // 7. الاتحاد - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/TUIC.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 20,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 20,
            'benefit_title' => 'تغطية شاملة ضد جميع المخاطر',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 20,
            'benefit_title' => 'تغطية السرقة الكلية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 20,
            'benefit_title' => 'تغطية الحريق والكوارث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 20,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 20,
            'benefit_title' => 'إصلاح في الوكالة المعتمدة',
        ]);

        // 8. GGI - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/GGI.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'تغطية شاملة للأضرار',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'تغطية كسر الزجاج',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'المساعدة على الطريق 24/7',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 21,
            'benefit_title' => 'سيارة بديلة عند الحاجة',
        ]);

        // 9. الخليج - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/GulfUnion.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 22,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 22,
            'benefit_title' => 'تغطية شاملة للحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 22,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 22,
            'benefit_title' => 'تغطية الحريق والانفجار',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 22,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 22,
            'benefit_title' => 'المساعدة على الطريق',
        ]);

        // 10. ولاء - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/Walaa.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'تغطية الأضرار الشاملة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'تغطية كسر الزجاج الأمامي',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'سيارة بديلة لمدة 30 يوم',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 23,
            'benefit_title' => 'إصلاح في الوكالة',
        ]);

        // 11. بروج - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/Buruj.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 24,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 24,
            'benefit_title' => 'تغطية شاملة للحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 24,
            'benefit_title' => 'تغطية السرقة الكلية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 24,
            'benefit_title' => 'تغطية الحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 24,
            'benefit_title' => 'تغطية الحوادث الشخصية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 24,
            'benefit_title' => 'المساعدة الفنية على الطريق',
        ]);

        // 12. ملاذ - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/Malath.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 25,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 25,
            'benefit_title' => 'تغطية الحوادث الشاملة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 25,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 25,
            'benefit_title' => 'تغطية كسر الزجاج والمرايا',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 25,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 25,
            'benefit_title' => 'سيارة بديلة عند الإصلاح',
        ]);

                // 13. سلامة - تأمين شامل
        Insurance::create([
            'insurance_type' => 2, // 2 => شامل
            'image' => 'style_files/frontend/img/partner/Salama.svg',
            'price' => rand(2000, 5000),
            'status' => 1, // 1 => Active
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'تغطية شاملة ضد جميع المخاطر',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'تغطية الحريق والكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'تغطية كسر الزجاج',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'المساعدة على الطريق على مدار الساعة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'سيارة بديلة لمدة 30 يوم',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 36,
            'benefit_title' => 'إصلاح في الوكالة المعتمدة',
        ]);

        // 14. التعاونية - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/Tawuniya.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'تغطية شاملة لجميع أنواع الحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'تغطية الحريق والانفجار',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'تغطية كسر الزجاج والمرايا',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'سيارة بديلة لمدة 21 يوم',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 37,
            'benefit_title' => 'المساعدة على الطريق 24/7',
        ]);

        // 15. ولاء للتكافل - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/Aljazira-Takaful.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 38,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 38,
            'benefit_title' => 'تغطية الأضرار الشاملة للمركبة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 38,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 38,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 38,
            'benefit_title' => 'تغطية كسر الزجاج الأمامي',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 38,
            'benefit_title' => 'سيارة بديلة لمدة 30 يوم',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 38,
            'benefit_title' => 'إصلاح في الوكالة المعتمدة',
        ]);

        // 16. الأهلية - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/SaudiEnaya.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'تغطية شاملة ضد جميع المخاطر',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'تغطية الحريق والكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'تغطية كسر الزجاج والمرايا',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'المساعدة على الطريق على مدار الساعة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 39,
            'benefit_title' => 'سيارة بديلة عند الإصلاح',
        ]);

        // 17. سند - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/UCA.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 40,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 40,
            'benefit_title' => 'تغطية الأضرار الشاملة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 40,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 40,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 40,
            'benefit_title' => 'تغطية كسر الزجاج',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 40,
            'benefit_title' => 'المساعدة الفنية على الطريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 40,
            'benefit_title' => 'سيارة بديلة لمدة 14 يوم',
        ]);

        // 18. الدرع العربي - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/ArabianShield.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 41,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ریال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 41,
            'benefit_title' => 'تغطية شاملة للحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 41,
            'benefit_title' => 'تغطية السرقة الكلية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 41,
            'benefit_title' => 'تغطية الحريق والانفجار',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 41,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 41,
            'benefit_title' => 'المساعدة على الطريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 41,
            'benefit_title' => 'إصلاح في الوكالة المعتمدة',
        ]);

        // 19. أمانة - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/Amana.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'تغطية شاملة لجميع الحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'تغطية الحريق والكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'تغطية كسر الزجاج الأمامي',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'سيارة بديلة لمدة 30 يوم',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 42,
            'benefit_title' => 'المساعدة على الطريق 24/7',
        ]);

        // 20. سلامة للتكافل - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/Wataniya.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 43,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 43,
            'benefit_title' => 'تغطية الأضرار الشاملة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 43,
            'benefit_title' => 'تغطية السرقة والحريق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 43,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 43,
            'benefit_title' => 'تغطية كسر الزجاج',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 43,
            'benefit_title' => 'المساعدة الفنية على الطريق',
        ]);

        // 21. الاتحاد التجاري - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/AXA.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 44,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 44,
            'benefit_title' => 'تغطية شاملة للحوادث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 44,
            'benefit_title' => 'تغطية السرقة الكلية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 44,
            'benefit_title' => 'تغطية الحريق والكوارث',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 44,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 44,
            'benefit_title' => 'سيارة بديلة عند الإصلاح',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 44,
            'benefit_title' => 'المساعدة على الطريق',
        ]);

        // 22. بوبا العربية - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/Allianz.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 45,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 45,
            'benefit_title' => 'تغطية الأضرار الشاملة للمركبة',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 45,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 45,
            'benefit_title' => 'تغطية الحريق والكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 45,
            'benefit_title' => 'تغطية كسر الزجاج والمرايا',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 45,
            'benefit_title' => 'المساعدة على الطريق على مدار الساعة',
        ]);

        // 23. ميدغلف للتكافل - تأمين شامل
        Insurance::create([
            'insurance_type' => 2,
            'image' => 'style_files/frontend/img/partner/MedGulf.svg',
            'price' => rand(2000, 5000),
            'status' => 1,
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'المسؤولية المدنية تجاه الغير بحد أقصى 10,000,000 ريال',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'تغطية شاملة ضد جميع المخاطر',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'تغطية السرقة الكلية والجزئية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'تغطية الحريق والانفجار',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'تغطية الكوارث الطبيعية',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'تغطية كسر الزجاج الأمامي',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'تغطية الحوادث الشخصية للسائق والركاب',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'المساعدة على الطريق 24/7',
        ]);
        InsuranceBenefit::create([
            'insurance_id' => 46,
            'benefit_title' => 'سيارة بديلة لمدة 30 يوم',
        ]);
    }
}
