<?php get_header(); ?>

<!-- Page Title -->
<h1 class="text-3xl font-bold text-center text-[#3b2f2f] mb-6">
    ☕ Coffee Stories
</h1>

<div class="max-w-6xl mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-6 p-4">

    <?php if (have_posts()): ?>

        <?php while (have_posts()): the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class("bg-white rounded-xl shadow p-4 hover:shadow-lg transition"); ?>>

                <!-- Featured Image -->
                <?php if (has_post_thumbnail()): ?>
                    <img src="<?php the_post_thumbnail_url('medium'); ?>" class="rounded-lg mb-3 w-full h-48 object-cover">
                <?php endif; ?>

                <!-- Title -->
                <h2 class="text-xl font-bold text-[#6f4e37] mb-2">
                    <a href="<?php the_permalink(); ?>" class="hover:underline">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <!-- Meta -->
                <div class="text-sm text-gray-500 mb-2">
                     <span>
                         ☕ <?php echo get_the_date(); ?> • Today: <?php echo current_time('F j, Y'); ?>
      <!-- #region --></span
                    <span>by Albert</span>
                </div>

                <!-- Excerpt -->
                <div class="text-gray-700 text-sm">
                    <?php the_excerpt(); ?>
                </div>

                <!-- Read More -->
                <a href="<?php the_permalink(); ?>" class="inline-block mt-3 text-[#3b2f2f] font-semibold hover:underline">
                    Read More →
                </a>

            </article>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="text-center text-gray-500">No coffee stories yet ☕</p>

    <?php endif; ?>

</div>

<!-- Pagination -->
<div class="text-center mt-6">
    <?php the_posts_navigation(); ?>
</div>

<?php get_footer(); ?>