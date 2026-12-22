<?php
/**
 * Dynamic Service Comparison Widget
 * Location: includes/service-comparison.php
 */

// Ensure $service is available, fallback to generic if not
$service_name = isset($service['title']) ? $service['title'] : 'Our Services';
?>

<!-- ============ SERVICE COMPARISON ============ -->
<section class="section comparison-section" style="background: #0A0A0A; border-top: 1px solid rgba(139, 92, 246, 0.1); border-bottom: 1px solid rgba(139, 92, 246, 0.1);">
    <div class="container-ft">
        
        <div class="section-header text-center reveal">
            <span class="section-eyebrow">The Difference</span>
            <h2 class="section-title">THINKINK vs. Typical Agencies</h2>
            <p class="section-sub">See exactly how our <strong><?= e($service_name) ?></strong> service compares to the old agency model.</p>
        </div>

        <div class="comparison-table-wrapper reveal">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th class="feature-col">Feature</th>
                        <th class="thinkink-col">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                                <i class="bi bi-lightning-charge-fill" style="color: #8B5CF6;"></i>
                                THINKINK
                            </div>
                        </th>
                        <th class="typical-col">Typical Agency</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1 -->
                    <tr>
                        <td class="feature-col">
                            <strong>Strategy</strong>
                            <span>How the plan is built.</span>
                        </td>
                        <td class="thinkink-col">
                            <div class="comp-icon yes"><i class="bi bi-check-lg"></i></div>
                            <span class="comp-text">Custom Data-Driven</span>
                        </td>
                        <td class="typical-col">
                            <div class="comp-icon no"><i class="bi bi-x-lg"></i></div>
                            <span class="comp-text">Cookie-Cutter Template</span>
                        </td>
                    </tr>

                    <!-- Row 2 -->
                    <tr>
                        <td class="feature-col">
                            <strong>Execution</strong>
                            <span>Who actually does the work.</span>
                        </td>
                        <td class="thinkink-col">
                            <div class="comp-icon yes"><i class="bi bi-check-lg"></i></div>
                            <span class="comp-text">Senior Strategists</span>
                        </td>
                        <td class="typical-col">
                            <div class="comp-icon no"><i class="bi bi-x-lg"></i></div>
                            <span class="comp-text">Junior Interns</span>
                        </td>
                    </tr>

                    <!-- Row 3 -->
                    <tr>
                        <td class="feature-col">
                            <strong>Pricing</strong>
                            <span>How transparent it is.</span>
                        </td>
                        <td class="thinkink-col">
                            <div class="comp-icon yes"><i class="bi bi-check-lg"></i></div>
                            <span class="comp-text">Clear USD / GBP</span>
                        </td>
                        <td class="typical-col">
                            <div class="comp-icon no"><i class="bi bi-x-lg"></i></div>
                            <span class="comp-text">Hidden Fees & % Markups</span>
                        </td>
                    </tr>

                    <!-- Row 4 -->
                    <tr>
                        <td class="feature-col">
                            <strong>Reporting</strong>
                            <span>How you track progress.</span>
                        </td>
                        <td class="thinkink-col">
                            <div class="comp-icon yes"><i class="bi bi-check-lg"></i></div>
                            <span class="comp-text">Live KPI Dashboards</span>
                        </td>
                        <td class="typical-col">
                            <div class="comp-icon no"><i class="bi bi-x-lg"></i></div>
                            <span class="comp-text">Confusing PDFs</span>
                        </td>
                    </tr>

                    <!-- Row 5 -->
                    <tr>
                        <td class="feature-col">
                            <strong>Contracts</strong>
                            <span>How long you are locked in.</span>
                        </td>
                        <td class="thinkink-col">
                            <div class="comp-icon yes"><i class="bi bi-check-lg"></i></div>
                            <span class="comp-text">Month-to-Month</span>
                        </td>
                        <td class="typical-col">
                            <div class="comp-icon no"><i class="bi bi-x-lg"></i></div>
                            <span class="comp-text">12-Month Lock-in</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<style>
/* Comparison Section Styles */
.comparison-table-wrapper {
    max-width: 900px;
    margin: 0 auto;
    background: #13131A;
    border: 1px solid rgba(139, 92, 246, 0.2);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
}

.comparison-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.comparison-table th {
    padding: 24px 20px;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #F5F3FF;
    border-bottom: 1px solid rgba(139, 92, 246, 0.2);
    background: rgba(139, 92, 246, 0.05);
}

.comparison-table th.feature-col { width: 40%; text-align: left; color: #94a3b8; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
.comparison-table th.thinkink-col { width: 30%; text-align: center; color: #8B5CF6; font-size: 18px; }
.comparison-table th.typical-col { width: 30%; text-align: center; color: #64748b; font-size: 16px; }

.comparison-table td {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    vertical-align: middle;
}

.comparison-table tr:last-child td { border-bottom: none; }

.comparison-table td.feature-col strong {
    display: block;
    font-family: 'Space Grotesk', sans-serif;
    font-size: 15px;
    color: #F5F3FF;
    margin-bottom: 4px;
}
.comparison-table td.feature-col span {
    font-size: 13px;
    color: #94a3b8;
    line-height: 1.5;
}

.comparison-table td.thinkink-col { text-align: center; background: rgba(139, 92, 246, 0.03); }
.comparison-table td.typical-col { text-align: center; }

.comp-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
    font-size: 14px;
}

.comp-icon.yes {
    background: rgba(139, 92, 246, 0.15);
    color: #8B5CF6;
    border: 1px solid rgba(139, 92, 246, 0.3);
}

.comp-icon.no {
    background: rgba(255, 255, 255, 0.05);
    color: #64748b;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.comp-text {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #cbd5e1;
}

.comparison-table td.thinkink-col .comp-text { color: #8B5CF6; }
.comparison-table td.typical-col .comp-text { color: #64748b; }

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .comparison-table, .comparison-table thead, .comparison-table tbody, .comparison-table th, .comparison-table td, .comparison-table tr {
        display: block;
    }
    .comparison-table thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
    }
    .comparison-table tr {
        border-bottom: 1px solid rgba(139, 92, 246, 0.2);
        padding: 16px;
    }
    .comparison-table td {
        border: none;
        position: relative;
        padding: 12px 0;
        text-align: left;
    }
    .comparison-table td.feature-col { width: 100%; text-align: left; margin-bottom: 12px; }
    .comparison-table td.thinkink-col, .comparison-table td.typical-col { width: 50%; float: left; text-align: center; background: transparent; }
    .comparison-table td.thinkink-col::before { content: "THINKINK"; display: block; font-size: 11px; color: #8B5CF6; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
    .comparison-table td.typical-col::before { content: "Typical Agency"; display: block; font-size: 11px; color: #64748b; font-weight: 700; margin-bottom: 8px; text-transform: uppercase; }
    .comparison-table tr::after { content: ""; display: table; clear: both; }
}
</style>