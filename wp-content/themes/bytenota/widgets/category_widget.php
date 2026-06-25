<?php

class ByteNota_Category_Widget extends WP_Widget {

	private const NUMBER_OF_POSTS = 5;

	/**
	 * Register widget with WordPress.
	 */
	function __construct() {
		parent::__construct(
			'bytenota_category_widget', // Base ID
			'Posts By Category [ByteNota]',
			array( 'description' => 'ByteNota Category Widget' ) // Args
		);
	}

	/**
	 * Front-end display of widget.
	 *
	 * @see WP_Widget::widget()
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Saved values from database.
	 */
	public function widget( $args, $instance ) {
		if (!is_single()) {
			return;
		}

		global $post;
		$current_post_id = $post->ID;
		$current_category = get_the_category( $current_post_id );
		$category_name = $current_category[0]->name;  
		$category_id = $current_category[0]->cat_ID;

		echo $args['before_widget'];
		echo $args['before_title'] . apply_filters( 'widget_title', 'Recent ' . $category_name . ' Posts' ) . $args['after_title'];

		?>

		<ul>

		<?php
			
			$args = array( 'posts_per_page' => self::NUMBER_OF_POSTS + 1, 'offset'=> 0, 'category' => $category_id );
			$category_posts = get_posts( $args );

			$post_number = 0;

			foreach ( $category_posts as $post ) : setup_postdata( $post );

				if (self::NUMBER_OF_POSTS === $post_number) {
					break;
				}

				if ($post->ID != $current_post_id) {
					$post_number++;
		?>
					<li>
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</li>
		<?php 
				}
			endforeach;
			wp_reset_postdata();
		?>

		</ul>

		</aside>

		<?php
	}

	/**
	 * Back-end widget form.
	 *
	 * @see WP_Widget::form()
	 *
	 * @param array $instance Previously saved values from database.
	 */
	public function form( $instance ) {
	}

	/**
	 * Sanitize widget form values as they are saved.
	 *
	 * @see WP_Widget::update()
	 *
	 * @param array $new_instance Values just sent to be saved.
	 * @param array $old_instance Previously saved values from database.
	 *
	 * @return array Updated safe values to be saved.
	 */
	public function update( $new_instance, $old_instance ) {
	}

}


// register ByteNota_Category_Widget widget
function register_bytenota_category_widget() {
    register_widget( 'ByteNota_Category_Widget' );
}
add_action( 'widgets_init', 'register_bytenota_category_widget' );
