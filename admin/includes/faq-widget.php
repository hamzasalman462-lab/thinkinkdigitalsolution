<?php
/**
 * Dynamic FAQ Widget
 * Location: includes/faq-widget.php
 */

$faq_page = $faq_page ?? 'default'; 
$faqs = [];
$contact_link = SITE_URL . '/contact.php';
$contact_text = 'Contact Us';
$contact_icon = 'bi-envelope';

switch ($faq_page) {
    case 'about':
        $faqs = [
            ['Who is THINKINK Digital Solution?', 'We are a global digital growth agency founded in 2018. We blend data-driven strategy, world-class design, and relentless optimization to turn online presences into revenue engines.'],
            ['What is your core philosophy?', 'We measure success in one currency: ROI. We don\'t hide behind vanity metrics. If a strategy doesn\'t perform, we pivot immediately.'],
            ['Where are you located?', 'We operate globally, with team members and clients across the USA, UK, and Pakistan. All our communication and pricing are handled in USD/GBP.'],
            ['How are you different from other agencies?', 'We operate as an extension of your team, not an external vendor. We provide radical transparency, direct access to senior strategists, and zero long-term lock-in contracts.'],
            ['How do I get started?', 'Simply book a free strategy call. We\'ll audit your current setup, identify immediate opportunities, and show you exactly how we\'d scale your brand. If we don\'t think we can beat your current results, we\'ll tell you.']
        ];
        $contact_link = SITE_URL . '/book-a-call.php';
        $contact_text = 'Book a Strategy Call';
        $contact_icon = 'bi-calendar-check';
        break;

    case 'contact':
        $faqs = [
            ['How fast do you reply to inquiries?', 'We usually respond to all contact forms and emails within 2-4 business hours. If you message us on WhatsApp, we typically reply even faster.'],
            ['Can I request a custom quote?', 'Absolutely. While we have standard pricing packages, we understand every business is unique. Tell us your goals and budget, and we\'ll build a custom strategy.'],
            ['Do you offer consultations before signing up?', 'Yes! We offer a free 30-minute strategy session where we audit your current marketing and identify bottlenecks. No pressure, no obligation.'],
            ['What information should I provide in my message?', 'To help us give you the best advice, let us know your website URL, your primary goals (e.g., leads, sales), and any specific challenges you are facing.'],
            ['Do you work with clients in my timezone?', 'Yes, we work with clients globally across the US, UK, and Asia. We schedule calls and meetings to accommodate your local time.']
        ];
        $contact_link = SITE_URL . '/book-a-call.php';
        $contact_text = 'Prefer a Call? Book Here';
        $contact_icon = 'bi-calendar-check';
        break;

    case 'book-a-call':
        $faqs = [
            ['What actually happens on the call?', 'It\'s a 30-minute deep dive. We review your current marketing, analyze what your competitors are doing, and give you a clear, actionable roadmap you can implement immediately.'],
            ['Do I need to prepare anything?', 'Just bring your goals and any specific questions you have. If you have access to your website analytics or recent ad performance data, that helps, but it\'s not required.'],
            ['Is there any pressure to buy?', 'None whatsoever. The call is 100% educational. If we are a good fit to work together, we\'ll discuss it. If not, you still leave with valuable strategic advice.'],
            ['Who will I be speaking with?', 'You will speak directly with a senior strategist or founder, not a junior salesperson or account manager.'],
            ['What if I need to reschedule?', 'No problem at all. Just reply to your confirmation email or message us on WhatsApp, and we\'ll find a new time that works for you.']
        ];
        $contact_link = SITE_URL . '/contact.php';
        $contact_text = 'Send a Message Instead';
        $contact_icon = 'bi-envelope';
        break;

    case 'pricing':
        $faqs = [
            ['Do I have to pay for the whole year upfront?', 'No. Most of our monthly services are billed month-to-month. We believe in earning your business every single month through results.'],
            ['Can I upgrade or downgrade my plan later?', 'Yes. You can upgrade, downgrade, or switch services at any time. We\'ll adjust your plan as your business needs change and grow.'],
            ['Are there any hidden fees?', 'Never. The price you see is the price you pay. Any third-party costs (like ad spend or software subscriptions) will be clearly outlined upfront.'],
            ['Do you offer custom packages?', 'Absolutely. If your needs don\'t fit a standard plan, we build a custom package based on your specific goals and budget.'],
            ['What payment methods do you accept?', 'We accept all major credit cards, bank transfers, and international payment gateways like Wise and Payoneer.']
        ];
        $contact_link = SITE_URL . '/contact.php';
        $contact_text = 'Request a Custom Quote';
        $contact_icon = 'bi-envelope';
        break;

    case 'services':
        $faqs = [
            ['Do you offer all digital marketing services in-house?', 'Yes. We do not outsource our core services. Our team handles strategy, SEO, paid ads, web development, and design all under one roof.'],
            ['How long does it take to see results?', 'Paid ads can show traction in days, while SEO and organic web development take 3-6 months. We set clear expectations during onboarding.'],
            ['Are your services customized?', 'Always. We never use one-size-fits-all templates. Every campaign, website, and strategy is built specifically for your brand and target audience.'],
            ['Can I combine multiple services?', 'Yes, and we highly recommend it! Combining SEO with Paid Ads, or Web Development with CRO, usually yields the best compounding results.'],
            ['Do you provide training for my in-house team?', 'Yes, we can provide training and documentation for your team, especially for web development, SEO, or analytics dashboards.']
        ];
        $contact_link = SITE_URL . '/book-a-call.php';
        $contact_text = 'Not sure? Book a Free Call';
        $contact_icon = 'bi-calendar-check';
        break;

    case 'service-detail':
        $faqs = [
            ['How do you track the success of this service?', 'We set up robust analytics and conversion tracking before we start. You will have access to a live dashboard to see exactly how this service is performing.'],
            ['Do I have to sign a long-term contract?', 'For most services, no. We work on a rolling monthly basis. We want you to stay because you are seeing results, not because you are locked in.'],
            ['What does your onboarding process look like?', 'Once you sign up, we schedule a kickoff call to gather access, align on goals, and set a timeline. You will be assigned a dedicated point of contact.'],
            ['Can this service be tailored to my industry?', 'Absolutely. While our core framework is data-driven, the specific tactics, keywords, and creative assets are completely customized to your niche.'],
            ['What if I am not happy with the results?', 'We are transparent. If something isn\'t working, we pivot. If you are fundamentally unhappy, you can cancel with a 14-day notice (subject to contract).']
        ];
        $contact_link = SITE_URL . '/contact.php';
        $contact_text = 'Get a Free Quote for this Service';
        $contact_icon = 'bi-envelope';
        break;

    case 'blog':
        $faqs = [
            ['Who writes the articles?', 'Our articles are written by our internal team of senior strategists, SEO experts, and guest contributors who are actively working in the field.'],
            ['How often do you publish new content?', 'We aim to publish 2-4 high-value articles per month. We prioritize quality and deep insights over posting daily fluff.'],
            ['Can I republish your content on my site?', 'You may quote excerpts with a link back to the original article. Please do not republish entire articles without written permission.'],
            ['Do you offer guest posting opportunities?', 'Occasionally. If you have a unique, high-quality perspective on digital marketing, reach out to us via the contact page.'],
            ['Are the strategies in the blog actually used by your agency?', 'Yes. The frameworks, tips, and tools we write about are the exact same ones we use to scale our clients\' businesses.']
        ];
        $contact_link = SITE_URL . '/contact.php';
        $contact_text = 'Have a Topic Idea? Contact Us';
        $contact_icon = 'bi-envelope';
        break;

    case 'portfolio':
        $faqs = [
            ['Can I see a full case study?', 'Yes, click on any project in our portfolio to view the full case study, including the challenge, our solution, and the exact results achieved.'],
            ['Do you work with startups?', 'Absolutely. We love working with ambitious startups and scaling brands. We offer flexible packages designed to fit startup budgets.'],
            ['What industries do you specialize in?', 'We have deep experience in e-commerce, SaaS, B2B services, real estate, and healthcare, but our data-driven framework works across almost any industry.'],
            ['How long do your projects usually take?', 'A standard web development project takes 4-8 weeks. Marketing retainers are ongoing, with the first significant results typically seen in 3-6 months.'],
            ['Can you work with my existing in-house team?', 'Yes! We often collaborate with in-house marketing teams, acting as an extension of your team to fill skill gaps or provide strategic oversight.']
        ];
        $contact_link = SITE_URL . '/book-a-call.php';
        $contact_text = 'Want Similar Results? Book a Call';
        $contact_icon = 'bi-calendar-check';
        break;

    case 'privacy':
        $faqs = [
            ['What information does THINKINK collect?', 'We collect information you voluntarily provide when filling out contact forms, booking calls, or subscribing to our newsletter (e.g., name, email, phone, and company details).'],
            ['How do you use my personal information?', 'Your information is used to respond to inquiries, schedule consultations, deliver the services you requested, and occasionally send relevant marketing updates.'],
            ['Do you share my data with third parties?', 'We never sell your personal data. We only share it with trusted third-party service providers (like email or analytics tools) that help us operate our business, under strict confidentiality agreements.'],
            ['How is my data protected?', 'We implement industry-standard security measures, including SSL encryption and secure servers, to protect your personal information from unauthorized access.'],
            ['How can I request to delete my data?', 'You can request access to, correction of, or deletion of your personal information at any time by emailing us at Stillwalkingtall462@gmail.com.']
        ];
        $contact_link = 'mailto:Stillwalkingtall462@gmail.com';
        $contact_text = 'Email us about Privacy';
        $contact_icon = 'bi-envelope-paper';
        break;

    case 'terms':
        $faqs = [
            ['What are the payment terms for your services?', 'Payment terms are outlined in your individual service agreement. Generally, monthly retainers are billed in advance, and project-based work requires a deposit before commencement.'],
            ['What is your cancellation policy?', 'For most services, we require a 14 to 30-day written notice of cancellation. Any outstanding fees for services rendered up to the termination date will be due.'],
            ['Who owns the deliverables (designs, code, content)?', 'Upon full payment, you retain full ownership of all final deliverables created for your project. We retain the right to use the work in our portfolio.'],
            ['Are you liable for marketing results?', 'While we use data-driven strategies to maximize results, we cannot guarantee specific sales numbers or rankings. Our liability is limited to the fees paid for the specific service.'],
            ['Can you change these terms?', 'Yes. We reserve the right to update these Terms & Conditions at any time. Continued use of our website or services constitutes acceptance of the updated terms.']
        ];
        $contact_link = 'mailto:Stillwalkingtall462@gmail.com';
        $contact_text = 'Email us about Terms';
        $contact_icon = 'bi-envelope-paper';
        break;

    default: // Homepage
        $faqs = [
            ['How long does it take to see results?', 'It depends on the service. Paid ads can start generating leads within days, while SEO and organic strategies typically take 3 to 6 months to show significant traction.'],
            ['Do you require long-term contracts?', 'No. We operate on a month-to-month basis for most services. We believe in earning your business every month through results.'],
            ['How do you report on progress?', 'You get access to a live dashboard that tracks your KPIs in real-time. Additionally, we send detailed monthly reports and hold regular check-in calls.'],
            ['Do you work with businesses outside the USA and UK?', 'Absolutely. While a large part of our client base is in the US and UK, we are a global agency and work with ambitious brands worldwide.'],
            ['What makes THINKINK different?', 'We operate as your in-house growth team, not an external vendor. We focus purely on ROI, maintain radical transparency, and don\'t hide behind vanity metrics.']
        ];
        $contact_link = SITE_URL . '/book-a-call.php';
        $contact_text = 'Book a Free Strategy Call';
        $contact_icon = 'bi-calendar-check';
        break;
}
?>

<!-- ============ UNIVERSAL FAQ SECTION ============ -->
<section class="section why-us universal-faq-section">
    <div class="container-ft">
        <div class="section-header">
            <span class="section-eyebrow">FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-sub">Got questions? We've got answers.</p>
        </div>

        <div class="faq-list" style="max-width: 800px; margin: 0 auto;">
            <?php foreach ($faqs as $faq): ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4><?= htmlspecialchars($faq[0]) ?></h4>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p><?= htmlspecialchars($faq[1]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Dynamic Contact Link -->
        <div class="faq-contact-link">
            <p>Still have questions?</p>
            <a href="<?= $contact_link ?>" class="btn-ft btn-outline-ft" style="margin-top: 12px;">
                <i class="bi <?= $contact_icon ?>"></i> <?= $contact_text ?>
            </a>
        </div>
    </div>
</section>

<!-- Universal FAQ Styles -->
<style>
    .universal-faq-section .faq-list { display: flex; flex-direction: column; gap: 12px; }
    .universal-faq-section .faq-item { 
        background: #13131A; 
        border: 1px solid rgba(139, 92, 246, 0.15); 
        border-radius: 12px; 
        overflow: hidden; 
        transition: border-color 0.3s ease; 
    }
    .universal-faq-section .faq-item:hover { border-color: rgba(139, 92, 246, 0.35); }
    .universal-faq-section .faq-question { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        padding: 20px 24px; 
        cursor: pointer; 
        user-select: none; 
        background: rgba(139, 92, 246, 0.02); 
    }
    .universal-faq-section .faq-question h4 { 
        margin: 0; 
        font-size: 16px; 
        font-weight: 600; 
        color: #F5F3FF; 
        font-family: 'Space Grotesk', sans-serif; 
    }
    .universal-faq-section .faq-question i { color: #8B5CF6; transition: transform 0.3s ease; }
    .universal-faq-section .faq-item.open .faq-question i { transform: rotate(180deg); }
    .universal-faq-section .faq-answer { 
        max-height: 0; 
        overflow: hidden; 
        transition: max-height 0.4s ease; 
        background: rgba(0, 0, 0, 0.2); 
    }
    .universal-faq-section .faq-item.open .faq-answer { max-height: 400px; }
    .universal-faq-section .faq-answer p { 
        padding: 0 24px 20px 24px; 
        margin: 0; 
        font-size: 14.5px; 
        line-height: 1.7; 
        color: #B4B4C4; 
    }

    /* Dynamic Contact Link Styling */
    .faq-contact-link {
        text-align: center;
        margin-top: 40px;
    }
    .faq-contact-link p {
        color: #94a3b8;
        font-size: 16px;
        margin-bottom: 8px;
    }
    .faq-contact-link .btn-outline-ft {
        display: inline-flex;
        border-color: rgba(139, 92, 246, 0.3);
    }
    .faq-contact-link .btn-outline-ft:hover {
        background: #8B5CF6;
        border-color: #8B5CF6;
        color: white;
    }
</style>

<!-- Universal FAQ Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const faqQuestions = document.querySelectorAll('.universal-faq-section .faq-question');
        faqQuestions.forEach(function (question) {
            question.addEventListener('click', function () {
                const item = this.parentElement;
                const allItems = document.querySelectorAll('.universal-faq-section .faq-item');
                allItems.forEach(function(otherItem) {
                    if (otherItem !== item) { otherItem.classList.remove('open'); }
                });
                item.classList.toggle('open');
            });
        });
    });
</script>