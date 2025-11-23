<?php get_header(); ?>

  <main>

    <div class="container">

			<div class="heading__wrap">
				<h1 class="title"><?php the_archive_title(); ?></h1>
			</div>

			
			<?php 
				$paged = (get_query_var('page')) ? get_query_var('page') : 1;

				$args_posts = ([
					'posts_per_page' => '10',
					'posts_per_archive_page' => '10',
					'post_type'   => 'post',
					'post_status' => 'publish',
					'order' => 'DESC',
					'paged' => $paged
				]);

				$posts = new WP_Query( $args_posts );
				$temp_query = $wp_query;
				$wp_query   = NULL;
				$wp_query   = $posts;

				if( $posts->have_posts() ) :
					while( $posts->have_posts() ) : $posts->the_post();

							get_template_part('template-parts/content/post');

					endwhile;
			
					$args = [
						'show_all'     => false,
						'end_size'     => 1,
						'mid_size'     => 1,
						'prev_next'    => true,
						'prev_text'    => __('«'),
						'next_text'    => __('»'),
						'add_args'     => false,
						'add_fragment' => '', 
						'screen_reader_text' => __('&nbsp;'),
						'class'        => 'pagination',
					];
						
					the_posts_pagination($args);

				endif;

				wp_reset_postdata(); 
			
				$wp_query = NULL;
				$wp_query = $temp_query;
			?>
        
        
    </div>

  </main>

<?php get_footer();