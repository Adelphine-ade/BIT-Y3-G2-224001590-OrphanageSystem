
<?php
$pageTitle = 'Dashboard';
$route = 'dashboard';

require __DIR__ . '/layout/header.php';
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">OVERVIEW</p>

        <h1>
            Good day, <?= e($_SESSION['username'] ?? 'there') ?> 👋
        </h1>

        <p class="muted">
            Here is what is happening in your care community.
        </p>
    </div>
</div>

<div class="welcome-panel">
    <div>
        <span class="eyebrow light">CAREBRIDGE WORKSPACE</span>

        <h2>Every child deserves a chance to thrive.</h2>

        <p>
            Keep important information organized and make every contribution count.
        </p>

        <a class="btn white" href="<?= e(url('children/create')) ?>">
            ＋ Register a child
        </a>
    </div>

    <div class="welcome-art">♡</div>
</div>

<div class="stats-grid">

    <article class="stat-card">
        <div class="stat-icon lilac">♡</div>

        <p>Children</p>

        <strong class="count-up" data-count="<?= (int)$childCount ?>"><?= (int)$childCount ?></strong>

        <span>Registered records</span>
    </article>

    <article class="stat-card">
        <div class="stat-icon peach">♧</div>

        <p>Sponsors</p>

        <strong class="count-up" data-count="<?= (int)$sponsorCount ?>"><?= (int)$sponsorCount ?></strong>

        <span>Community supporters</span>
    </article>

    <article class="stat-card">
        <div class="stat-icon mint">◎</div>

        <p>Donations</p>

        <strong class="count-up" data-count="<?= (int)$donationCount ?>"><?= (int)$donationCount ?></strong>

        <span>Recorded contributions</span>
    </article>

    <article class="stat-card">
        <div class="stat-icon gold">₣</div>

        <p>Total donations</p>

        <strong class="money count-up" data-count="<?= e((string)(float)$donationTotal) ?>" data-decimals="0"><?= e(number_format((float)$donationTotal, 0)) ?></strong>

        <span>Amount recorded</span>
    </article>

</div>

<section class="insights-grid" aria-label="CareBridge data insights">
    <article class="insight-card donation-chart-card">
        <div class="insight-heading">
            <div>
                <span class="eyebrow">GIVING OVER TIME</span>
                <h2>Donation overview</h2>
                <p class="muted">Monthly contributions across the last six months</p>
            </div>
            <span class="insight-icon">↗</span>
        </div>
        <div class="bar-chart" role="img" aria-label="Monthly donation totals for the last six months">
            <?php foreach ($monthlyDonationData as $month): ?>
                <?php $barHeight = $month['total'] > 0 ? max(7, ($month['total'] / $monthlyDonationMax) * 100) : 3; ?>
                <div class="bar-column">
                    <span class="bar-value"><?= e(number_format($month['total'], 0)) ?></span>
                    <div class="bar-track"><span class="bar-fill" style="--bar-height: <?= e((string)$barHeight) ?>%"></span></div>
                    <span class="bar-label"><?= e($month['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="chart-footnote"><span class="legend-dot green-dot"></span> Donations recorded in the system</div>
    </article>

    <article class="insight-card children-chart-card">
        <div class="insight-heading">
            <div>
                <span class="eyebrow">CHILDREN</span>
                <h2>Children by gender</h2>
                <p class="muted">A snapshot of registered child records</p>
            </div>
            <span class="insight-icon pink-icon">♡</span>
        </div>
        <div class="donut-layout">
            <div class="donut-chart <?= $genderTotal === 0 ? 'empty-donut' : '' ?>" style="--female-share: <?= e((string)$femaleShare) ?>%" role="img" aria-label="<?= (int)$childGenderCounts['Female'] ?> female and <?= (int)$childGenderCounts['Male'] ?> male children">
                <div class="donut-hole"><strong><?= (int)$genderTotal ?></strong><span>children</span></div>
            </div>
            <div class="donut-legend">
                <div><span class="legend-dot pink-dot"></span><span>Female</span><strong><?= (int)$childGenderCounts['Female'] ?></strong></div>
                <div><span class="legend-dot green-dot"></span><span>Male</span><strong><?= (int)$childGenderCounts['Male'] ?></strong></div>
                <small>Based on saved child records</small>
            </div>
        </div>
        <a class="insight-link" href="<?= e(url('children')) ?>">View children <span>→</span></a>
    </article>
</section>

<div class="care-note">
    <div class="care-note-art" aria-hidden="true"><span>✦</span><b>♡</b><i>✧</i></div>
    <div><span class="eyebrow">A LITTLE REMINDER</span><h3>Small acts of kindness create brighter futures.</h3><p>Thank you for keeping every child’s story, support and progress connected.</p></div>
</div>

<div class="section-heading">
    <div>
        <h2>Quick actions</h2>

        <p class="muted">
            Go directly to a common task.
        </p>
    </div>
</div>

<div class="quick-grid">

    <a class="quick-card" href="<?= e(url('children')) ?>">
        <span>♡</span>

        <div>
            <strong>Manage children</strong>

            <small>View and update child records</small>
        </div>

        <b>→</b>
    </a>

    <a class="quick-card" href="<?= e(url('sponsors')) ?>">
        <span>♧</span>

        <div>
            <strong>Manage sponsors</strong>

            <small>Keep sponsor information current</small>
        </div>

        <b>→</b>
    </a>

    <a class="quick-card" href="<?= e(url('donations/create')) ?>">
        <span>＋</span>

        <div>
            <strong>Record a donation</strong>

            <small>Register a new contribution</small>
        </div>

        <b>→</b>
    </a>

</div>

<?php
require __DIR__ . '/layout/footer.php';
?>
