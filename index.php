<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Next_Removals
 */

get_header();
?>

<main class="flex-1 w-full bg-white py-16 font-sans">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <?php if ( have_posts() ) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('bg-zinc-50 border border-zinc-200 rounded-2xl p-6 space-y-4 text-left'); ?>>
                        <header class="space-y-2">
                            <span class="text-[10px] font-mono font-black text-[#E53935] uppercase tracking-widest bg-red-50 border border-red-100 rounded-full px-3 py-1 w-fit block">
                                <?php the_category(', '); ?>
                            </span>
                            <h2 class="text-xl font-black text-slate-955 uppercase tracking-tight m-0">
                                <a href="<?php the_permalink(); ?>" class="hover:text-[#E53935] transition-colors">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                <?php the_date(); ?> | By <?php the_author(); ?>
                            </div>
                        </header>

                        <div class="text-xs text-slate-600 leading-relaxed font-semibold">
                            <?php the_excerpt(); ?>
                        </div>

                        <footer class="pt-2">
                            <a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-[#E53935] hover:text-[#c62828] transition-colors">
                                Read More <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </footer>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="mt-12 flex justify-center gap-4 text-xs font-black uppercase tracking-wider">
                <?php
                the_posts_navigation( array(
                    'prev_text' => __( 'Older posts', 'next-removals' ),
                    'next_text' => __( 'Newer posts', 'next-removals' ),
                ) );
                ?>
            </div>

        <?php else : ?>
            <div class="text-center py-12 space-y-4">
                <h2 class="text-2xl font-black text-slate-950 uppercase">No Content Found</h2>
                <p class="text-sm text-slate-500">It seems we can&rsquo;t find what you&rsquo;re looking for.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
