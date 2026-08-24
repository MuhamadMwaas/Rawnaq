<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'about-us' => [
                'title' => ['ar' => 'من نحن', 'en' => 'About us'],
                'body' => [
                    'ar' => "رونق متجر ألبسة نسائية ورجالية يقدّم قطعاً منتقاة بعناية بأسعار عادلة.\n\nنؤمن أن الأناقة تبدأ من التفاصيل: خامة جيدة، قصّة مدروسة، وتجربة شراء بسيطة تصل إليك حيثما كنت — عبر واتساب.",
                    'en' => "RAWNAQ is a women & men clothing store offering carefully picked pieces at fair prices.\n\nWe believe elegance starts with details: good fabric, a considered cut, and a simple buying experience delivered to you via WhatsApp.",
                ],
            ],
            'shipping-and-return' => [
                'title' => ['ar' => 'الشحن والاستبدال والإرجاع', 'en' => 'Shipping, exchange & returns'],
                'body' => [
                    'ar' => "الشحن\nنشحن لجميع المدن خلال 2–5 أيام عمل، وأجور التوصيل نتفق عليها معك مباشرة على واتساب حسب المدينة.\n\nالاستبدال\nيمكنك استبدال القطعة خلال 14 يوماً من الاستلام بشرط بقائها بحالتها الأصلية وبطاقاتها المرفقة.\n\nالإرجاع\nفي حال وصول قطعة معيبة أو خطأ في الإرسال نتحمّل كامل المسؤولية ونستبدلها فوراً.",
                    'en' => "Shipping\nWe ship to all cities within 2-5 business days; delivery cost is agreed on WhatsApp per city.\n\nExchange\nYou may exchange an item within 14 days of delivery provided it stays in original condition with tags attached.\n\nReturns\nFor defective or wrong items we take full responsibility and replace them right away.",
                ],
            ],
            'size-guide' => [
                'title' => ['ar' => 'دليل المقاسات', 'en' => 'Size guide'],
                'body' => [
                    'ar' => "المقاسات الحرفية (S/M/L/XL) تعتمد على قياسات الجسم بالسنتيمتر:\n\nS: صدر 84–88 · M: صدر 88–92 · L: صدر 92–97 · XL: صدر 97–103\n\nالمقاسات الرقمية (38–48) للبناطيل تعتمد على محيط الخصر.\n\nإذا كنت بين مقاسين ننصح باختيار الأكبر، ويسعدنا مساعدتك على واتساب قبل الطلب.",
                    'en' => "Letter sizes (S/M/L/XL) follow body measurements in cm:\n\nS: chest 84-88 · M: chest 88-92 · L: chest 92-97 · XL: chest 97-103\n\nNumeric sizes (38-48) for pants follow waist circumference.\n\nBetween two sizes? Pick the larger one — and we are happy to help on WhatsApp before you order.",
                ],
            ],
            'privacy-policy' => [
                'title' => ['ar' => 'سياسة الخصوصية', 'en' => 'Privacy policy'],
                'body' => [
                    'ar' => "نجمع البيانات اللازمة لتنفيذ طلبك فقط: الاسم ورقم الهاتف والعنوان إن اخترت مشاركته.\n\nلا نشارك بياناتك مع أي طرف ثالث لأغراض تسويقية، ولا نطلب أي معلومات دفع إلكتروني إطلاقاً — الطلب والتأكيد يجريان عبر واتساب.",
                    'en' => "We only collect the data needed to fulfil your order: name, phone number, and address if you choose to share it.\n\nWe never share your data with third parties for marketing, and we never ask for online payment details — ordering happens entirely via WhatsApp.",
                ],
            ],
            'terms' => [
                'title' => ['ar' => 'الشروط والأحكام', 'en' => 'Terms & conditions'],
                'body' => [
                    'ar' => "بإرسال طلب عبر الموقع فأنت توافق على:\n\n1. الطلب يُنفَّذ بعد تأكيده معك على واتساب.\n2. الأسعار المعروضة بالليرة السورية وقابلة للتغيير.\n3. أجور التوصيل تُحدَّد حسب المدينة عند التأكيد.\n4. الاستبدال خلال 14 يوماً وفق سياسة الاستبدال.",
                    'en' => "By placing an order through the site you agree that:\n\n1. The order is executed after confirmation with you on WhatsApp.\n2. Listed prices are in Syrian Pounds and subject to change.\n3. Delivery cost is set per city upon confirmation.\n4. Exchange within 14 days per the exchange policy.",
                ],
            ],
        ];

        foreach ($pages as $slug => $data) {
            Page::updateOrCreate(['slug' => $slug], $data + ['is_active' => true]);
        }
    }
}
