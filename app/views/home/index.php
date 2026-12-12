<section class="hero hero-editorial">
    <div class="hero-copy">
        <p class="eyebrow">EVERLACE BRIDAL &middot; RWANDA</p>
        <h1>A dress to remember. A day that is yours.</h1>
        <p>Discover a considered collection of bridal dresses, then reserve the one that feels like you.</p>
        <div class="hero-actions">
            <a class="btn" href="<?= e(url('dresses')) ?>">Explore the collection</a>
            <?php if (Auth::isAdmin()): ?>
                <a class="btn btn-outline" href="<?= e(url('admin')) ?>">Admin dashboard</a>
            <?php elseif (!Auth::check()): ?>
                <a class="text-link" href="<?= e(url('auth/register')) ?>">Create an account <span aria-hidden="true">&#8599;</span></a>
            <?php else: ?>
                <a class="text-link" href="<?= e(url('rentals/create')) ?>">Start a rental <span aria-hidden="true">&#8599;</span></a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <span class="hero-art-caption">THE BRIDAL EDITION</span>
        <span class="hero-art-monogram">E</span>
        <span class="hero-art-note">Made for your<br>once-in-a-lifetime</span>
    </div>
</section>

<section class="collection-section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">FIND YOUR LOOK</p>
            <h2>Available now</h2>
        </div>
        <a class="text-link" href="<?= e(url('dresses')) ?>">View all dresses <span aria-hidden="true">&#8599;</span></a>
    </div>
    <?php if (!$featured): ?>
        <p class="muted">No dresses available at the moment.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($featured as $d): ?>
                <article class="card">
                    <?php if ($img = Dress::imageUrl($d['image'])): ?>
                        <img class="card-img" src="<?= e($img) ?>" alt="<?= e($d['name']) ?>" loading="lazy">
                    <?php else: ?>
                        <div class="card-img placeholder">No photo</div>
                    <?php endif; ?>
                    <h3><?= e($d['name']) ?></h3>
                    <p class="muted">Size <?= e($d['size']) ?> &middot; <?= e($d['color']) ?></p>
                    <p class="price"><?= e(money($d['rental_price'])) ?> <span class="muted">/ day</span></p>
                    <?php if (!Auth::isAdmin()): ?>
                        <a class="btn btn-small" href="<?= e(url('rentals/create', ['dress_id' => $d['dress_id']])) ?>">Rent this dress</a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
