<?php
/*
Template Name: Promos Page Template (CMB2 Version)
*/
get_header();

// Ambil Meta Data dari CMB2
$hero_bg_url = get_post_meta( get_the_ID(), 'bc_promo_hero_bg', true );
if ( empty( $hero_bg_url ) ) {
    $hero_bg_url = 'https://lh3.googleusercontent.com/aida-public/AB6AXuAPouvZx-3-9HduUKYAS1JjH-l3lWlWvMMlwD6Il3UACBe5K9x4OEpOE_mDlZ2AmuZ9HO-iaim5y7Ty2snU9aq_n179FaoV-BWObKmLgNFgHw6yw_ysAwLQ7Nj-3eRn1IM_yIHzI1o4fukP3_4MWc5LxSunnHumqaAJCd55vN3tpsPCtZITdFaR5TIYyiv_otes7hPLEBmGyZa3gZU0Xgu5rhRmLIejlLlvgWHvXnUyt_valr-mtuOdfg';
}

$hero_badge_icon = get_post_meta( get_the_ID(), 'bc_promo_hero_badge_icon', true ) ?: 'stars';
$hero_badge_text = get_post_meta( get_the_ID(), 'bc_promo_hero_badge_text', true ) ?: 'Best Rates for Direct Booking';
$hero_title      = get_post_meta( get_the_ID(), 'bc_promo_hero_title', true ) ?: 'PROMOS';
$hero_desc       = get_post_meta( get_the_ID(), 'bc_promo_hero_desc', true ) ?: 'Special offers for hotel rooms, villas, or apartments with exclusive discounts you won\'t find at any other time.';

$promo_cards = get_post_meta( get_the_ID(), 'bc_promo_cards', true );
?>

<!-- Tailwind CSS Config & Fonts for New Design -->
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800&family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    "electric-lime": "#B4F523",
                    "deep-forest": "#0E2A1E",
                    "gold-accent": "#D4AF37",
                    "bali-teal": "#106E6E",
                    "surface-container-lowest": "#ffffff",
                    "surface-variant": "#e2e2e2",
                    "on-surface-variant": "#424844",
                    "outline": "#727974",
                    "error": "#ba1a1a",
                    "on-error": "#ffffff",
                    "on-primary": "#ffffff",
                    "tertiary-fixed-dim": "#9cd900",
                    "surface-container-high": "#e8e8e8",
                },
                borderRadius: {
                    "16px": "16px"
                },
                spacing: {
                    "section-gap": "120px",
                    "margin-desktop": "80px",
                    "margin-mobile": "20px",
                    "gutter": "24px",
                },
                fontFamily: {
                    "display-lg": ["Playfair Display"],
                    "headline-xl": ["Playfair Display"],
                    "body-lg": ["Plus Jakarta Sans"],
                    "body-md": ["Plus Jakarta Sans"],
                    "label-bold": ["Outfit"],
                    "badge-direct": ["Outfit"],
                }
            }
        }
    }
</script>
<style>
    .bc-promo-page {
        font-family: "Plus Jakarta Sans", sans-serif;
    }
    .bc-promo-page .hero-overlay {
        background: linear-gradient(180deg, rgba(14,42,30,0.6) 0%, rgba(14,42,30,0.9) 100%);
    }
    .bc-promo-page .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0px 10px 30px rgba(14, 42, 30, 0.08);
    }
</style>

<div class="bc-promo-page min-h-screen flex flex-col bg-[#f9f9f9] text-[#1a1c1c]">
    <main class="flex-grow">
        <!-- Hero Section -->
        <section class="relative h-[60vh] min-h-[500px] flex items-center justify-center">
            <div class="absolute inset-0 bg-cover bg-center w-full h-full" style="background-image: url('<?php echo esc_url($hero_bg_url); ?>')"></div>
            <div class="absolute inset-0 hero-overlay"></div>
            
            <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-4xl mx-auto flex flex-col items-center">
                <?php if ( ! empty( $hero_badge_text ) ) : ?>
                <div class="inline-flex items-center gap-2 bg-electric-lime px-4 py-2 rounded-full mb-6 shadow-lg">
                    <?php if ( ! empty( $hero_badge_icon ) ) : ?>
                    <span class="material-symbols-outlined text-deep-forest" style="font-variation-settings: 'FILL' 1;"><?php echo esc_html($hero_badge_icon); ?></span>
                    <?php endif; ?>
                    <span class="font-badge-direct text-[12px] font-[800] leading-none tracking-[0.1em] text-deep-forest uppercase"><?php echo esc_html($hero_badge_text); ?></span>
                </div>
                <?php endif; ?>

                <h1 class="font-display-lg text-[64px] font-[700] leading-[1.1] tracking-[-0.02em] text-surface-container-lowest mb-6">
                    <?php echo esc_html($hero_title); ?>
                </h1>
                
                <p class="font-body-lg text-[18px] text-surface-variant max-w-2xl mx-auto">
                    <?php echo esc_html($hero_desc); ?>
                </p>
            </div>
        </section>

        <!-- Promos Grid -->
        <section class="py-section-gap px-margin-mobile md:px-margin-desktop max-w-[1280px] mx-auto -mt-20 relative z-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                
                <?php if ( ! empty( $promo_cards ) && is_array( $promo_cards ) ) : ?>
                    <?php foreach ( $promo_cards as $card ) : 
                        $image_url    = isset($card['image']) ? $card['image'] : 'https://placehold.co/800x600';
                        $badge_style  = isset($card['badge_style']) ? $card['badge_style'] : 'gold';
                        $badge_text   = isset($card['badge_text']) ? $card['badge_text'] : '';
                        $badge_icon   = isset($card['badge_icon']) ? $card['badge_icon'] : '';
                        
                        $cat_text     = isset($card['category']) ? $card['category'] : '';
                        $cat_color    = isset($card['category_color']) ? $card['category_color'] : 'teal';
                        $cat_class    = ($cat_color === 'red') ? 'text-error' : 'text-bali-teal';
                        
                        $title        = isset($card['title']) ? $card['title'] : '';
                        $desc         = isset($card['description']) ? $card['description'] : '';
                        $terms        = isset($card['terms']) ? $card['terms'] : '*Terms and Conditions apply';
                        
                        $btn_text     = isset($card['button_text']) ? $card['button_text'] : 'Book Now';
                        $btn_url      = isset($card['button_url']) ? $card['button_url'] : '#';
                        $btn_style    = isset($card['button_style']) ? $card['button_style'] : 'dark';
                        $btn_class    = ($btn_style === 'lime') 
                                        ? 'bg-electric-lime text-deep-forest hover:bg-tertiary-fixed-dim' 
                                        : 'bg-deep-forest text-on-primary hover:bg-bali-teal';
                    ?>
                    
                    <div class="glass-card rounded-16px overflow-hidden flex flex-col group hover:-translate-y-1 transition-transform duration-300">
                        <div class="relative h-64 overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" />
                            
                            <?php if ( ! empty($badge_text) && $badge_style !== 'none' ) : ?>
                                <?php if ( $badge_style === 'gold' ) : ?>
                                    <div class="absolute top-4 left-4 bg-surface-container-lowest/90 backdrop-blur px-3 py-1.5 rounded-md border border-gold-accent flex items-center gap-2">
                                        <?php if ( ! empty($badge_icon) ) : ?>
                                        <span class="material-symbols-outlined text-gold-accent text-sm"><?php echo esc_html($badge_icon); ?></span>
                                        <?php endif; ?>
                                        <span class="font-label-bold text-[14px] font-[700] tracking-[0.05em] text-deep-forest"><?php echo esc_html($badge_text); ?></span>
                                    </div>
                                <?php elseif ( $badge_style === 'red' ) : ?>
                                    <div class="absolute top-4 right-4 bg-error text-on-error font-badge-direct text-[12px] font-[800] px-3 py-1.5 rounded-md uppercase tracking-[0.1em]">
                                        <?php echo esc_html($badge_text); ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        <div class="p-8 flex flex-col flex-grow bg-surface-container-lowest">
                            <?php if ( ! empty($cat_text) ) : ?>
                            <div class="uppercase tracking-widest font-label-bold text-[14px] font-[700] mb-2 <?php echo esc_attr($cat_class); ?>">
                                <?php echo esc_html($cat_text); ?>
                            </div>
                            <?php endif; ?>
                            
                            <h2 class="font-headline-xl text-[48px] font-[700] leading-[1.2] text-deep-forest mb-2">
                                <?php echo esc_html($title); ?>
                            </h2>
                            
                            <p class="font-body-md text-[16px] text-on-surface-variant mb-6">
                                <?php echo esc_html($desc); ?>
                            </p>
                            
                            <div class="mt-auto pt-6 border-t border-surface-container-high flex flex-col sm:flex-row justify-between items-center gap-4">
                                <div class="text-sm italic text-outline"><?php echo esc_html($terms); ?></div>
                                <a href="<?php echo esc_url($btn_url); ?>" class="w-full sm:w-auto inline-block text-center font-label-bold text-[14px] font-[700] px-8 py-3 rounded-lg transition-colors duration-300 <?php echo esc_attr($btn_class); ?>">
                                    <?php echo esc_html($btn_text); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="text-center w-full col-span-1 md:col-span-2 text-on-surface-variant">No promos available at the moment.</p>
                <?php endif; ?>
                
            </div>
        </section>
    </main>
</div>

<?php get_footer(); ?>
