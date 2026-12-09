<?php
/**
 * Páginas internas — mantém o cabeçalho e o rodapé do EEEP Tema.
 */
if (!defined('ABSPATH')) exit;

// Carrega a folha adicional somente quando este template é utilizado.
add_action('wp_enqueue_scripts', static function () {
    $arquivo = 'assets/css/paginas-internas.css';
    $caminho = get_theme_file_path($arquivo);
    if (is_readable($caminho)) {
        wp_enqueue_style('eeep-paginas-internas', get_theme_file_uri($arquivo),
            array('eeep-style'), (string) filemtime($caminho));
    }
}, 20);

get_header(); // O header.php original já abre <main id="primary-content">.
?>
<div class="eeep-pagina-interna">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('eeep-pagina-cartao'); ?>>
                <header class="eeep-pagina-cabecalho">
                    <h1 class="eeep-pagina-titulo"><?php the_title(); ?></h1>
                </header>
                <?php if (has_post_thumbnail() && !post_password_required()) : ?>
                    <div class="eeep-pagina-destaque">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                <div class="entry-content eeep-pagina-conteudo">
                    <?php the_content(); ?>
                    <?php wp_link_pages(array('before' => '<nav class="eeep-pagina-paginacao" aria-label="Páginas do documento">Páginas: ', 'after' => '</nav>')); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</div>
<?php get_footer(); // O footer.php original fecha o main. ?>
