<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\{
    AboutSectionController,
    AppSettingController,
    BlogCommentController,
    BlogPostController,
    ContactSectionController,
    DashboardController,
    FaqController,
    FooterSectionController,
    GalleryItemController,
    HeroSlideController,
    LandingSettingController,
    PricingPlanController,
    ProjectController,
    QuoteRequestController,
    ServiceController,
    TeamMemberController,
    TestimonialController,
    UserController,
    WhyUsSectionController
};
use App\Http\Controllers\Api\UserDashboardController;

use App\Http\Controllers\Api\Public\{
    BlogPublicController,
    GalleryPublicController,
    LandingController,
    LandingSettingPublicController,
    ProjectPublicController,
    QuoteController
};

// ============================================================
// PUBLIC
// ============================================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['auth:sanctum', 'signed'])
    ->name('verification.verify');

Route::post('/public/quotes', [QuoteController::class, 'store']);

Route::prefix('landing')->group(function () {
    Route::get('/', [LandingController::class, 'index']);
    Route::get('/section/{type}', [LandingController::class, 'getSection']);
    Route::get('/hero', [LandingController::class, 'getHero']);
    Route::get('/about', [LandingController::class, 'getAbout']);
    Route::get('/services', [LandingController::class, 'getServices']);
    Route::get('/whyus', [LandingController::class, 'getWhyUs']);
    Route::get('/projects', [LandingController::class, 'getProjects']);
    Route::get('/gallery', [LandingController::class, 'getGallery']);
    Route::get('/team', [LandingController::class, 'getTeam']);
    Route::get('/testimonials', [LandingController::class, 'getTestimonials']);
    Route::get('/pricing', [LandingController::class, 'getPricing']);
    Route::get('/faq', [LandingController::class, 'getFaq']);
    Route::get('/blog', [LandingController::class, 'getBlog']);
    Route::get('/contact', [LandingController::class, 'getContact']);
    Route::get('/footer', [LandingController::class, 'getFooter']);
});

Route::prefix('landing-settings')->group(function () {
    Route::get('/', [LandingSettingPublicController::class, 'index']);
});
// ---- Public social links (widget) ----
Route::get('/public/social-links', [\App\Http\Controllers\Api\Public\SocialLinkPublicController::class, 'index']);

Route::get('/public/gallery', [GalleryPublicController::class, 'index']);
Route::get('/public/projects', [ProjectPublicController::class, 'index']);
Route::get('/public/projects/{slug}', [ProjectPublicController::class, 'show']);

// ---- Public blog (list + detail + comment submission) ----
Route::prefix('public/blog')->group(function () {
    Route::get('/', [BlogPublicController::class, 'index']);
    Route::get('/{slug}', [BlogPublicController::class, 'show']);
    Route::post('/{slug}/comments', [BlogPublicController::class, 'storeComment']);
});
Route::get('/public/partners', [\App\Http\Controllers\Api\Public\PartnerPublicController::class, 'index']);
// ============================================================
// AUTHENTICATED (any role)
// ============================================================
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('user')->group(function () {
        Route::get('/profile', [UserDashboardController::class, 'profile']);
        Route::put('/profile', [UserDashboardController::class, 'updateProfile']);
        Route::post('/avatar', [UserDashboardController::class, 'updateAvatar']);
        Route::post('/change-password', [UserDashboardController::class, 'changePassword']);
    });
});

// ============================================================
// ADMIN ONLY
// ============================================================
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{user}', [UserController::class, 'update']);
    Route::post('/users/{user}/status', [UserController::class, 'updateStatus']);
    // Social Links
    Route::prefix('social-links')->group(function () {
        Route::post('/reorder',      [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'reorder']);
        Route::post('/bulk-status',  [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'bulkDelete']);
        Route::get('/',              [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'index']);
        Route::post('/',             [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'store']);
        Route::get('/{socialLink}',  [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'show']);
        Route::put('/{socialLink}',  [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'update']);
        Route::delete('/{socialLink}', [\App\Http\Controllers\Api\Admin\SocialLinkController::class, 'destroy']);
    });
    // App settings
    Route::get('/settings', [AppSettingController::class, 'index']);
    Route::put('/settings', [AppSettingController::class, 'update']);

    // Hero Slides
    Route::prefix('hero-slides')->group(function () {
        Route::post('/reorder', [HeroSlideController::class, 'reorder']);
        Route::post('/bulk-status', [HeroSlideController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [HeroSlideController::class, 'bulkDelete']);
        Route::get('/', [HeroSlideController::class, 'index']);
        Route::post('/', [HeroSlideController::class, 'store']);
        Route::get('/{heroSlide}', [HeroSlideController::class, 'show']);
        Route::post('/{heroSlide}', [HeroSlideController::class, 'update']); // ← multipart-safe
        Route::put('/{heroSlide}', [HeroSlideController::class, 'update']);
        Route::delete('/{heroSlide}', [HeroSlideController::class, 'destroy']);
    });
    // Partners
    Route::prefix('partners')->group(function () {
        Route::post('/reorder',      [\App\Http\Controllers\Api\Admin\PartnerController::class, 'reorder']);
        Route::post('/bulk-status',  [\App\Http\Controllers\Api\Admin\PartnerController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [\App\Http\Controllers\Api\Admin\PartnerController::class, 'bulkDelete']);
        Route::get('/',              [\App\Http\Controllers\Api\Admin\PartnerController::class, 'index']);
        Route::post('/',             [\App\Http\Controllers\Api\Admin\PartnerController::class, 'store']);
        Route::get('/{partner}',     [\App\Http\Controllers\Api\Admin\PartnerController::class, 'show']);
        Route::post('/{partner}',    [\App\Http\Controllers\Api\Admin\PartnerController::class, 'update']); // multipart-safe
        Route::put('/{partner}',     [\App\Http\Controllers\Api\Admin\PartnerController::class, 'update']);
        Route::delete('/{partner}',  [\App\Http\Controllers\Api\Admin\PartnerController::class, 'destroy']);
    });
    // About
    Route::prefix('about-sections')->group(function () {
        Route::delete('/bulk-delete', [AboutSectionController::class, 'bulkDelete']);
        Route::get('/', [AboutSectionController::class, 'index']);
        Route::post('/', [AboutSectionController::class, 'store']);
        Route::get('/{aboutSection}', [AboutSectionController::class, 'show']);
        Route::post('/{aboutSection}', [AboutSectionController::class, 'update']); // ← multipart-safe
        Route::put('/{aboutSection}', [AboutSectionController::class, 'update']);
        Route::delete('/{aboutSection}', [AboutSectionController::class, 'destroy']);
    });

    // Services
    Route::prefix('services')->group(function () {
        Route::post('/reorder', [ServiceController::class, 'reorder']);
        Route::post('/bulk-status', [ServiceController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [ServiceController::class, 'bulkDelete']);
        Route::get('/', [ServiceController::class, 'index']);
        Route::post('/', [ServiceController::class, 'store']);
        Route::get('/{service}', [ServiceController::class, 'show']);
        Route::post('/{service}', [ServiceController::class, 'update']); // ← multipart-safe
        Route::put('/{service}', [ServiceController::class, 'update']);
        Route::delete('/{service}', [ServiceController::class, 'destroy']);
    });

    // Why Us
    Route::prefix('why-us-sections')->group(function () {
        Route::get('/', [WhyUsSectionController::class, 'index']);
        Route::post('/', [WhyUsSectionController::class, 'store']);
        Route::get('/{whyUsSection}', [WhyUsSectionController::class, 'show']);
        Route::post('/{whyUsSection}', [WhyUsSectionController::class, 'update']); // ← multipart-safe
        Route::put('/{whyUsSection}', [WhyUsSectionController::class, 'update']);
        Route::delete('/{whyUsSection}', [WhyUsSectionController::class, 'destroy']);
    });

    // Team
    Route::prefix('team-members')->group(function () {
        Route::post('/reorder', [TeamMemberController::class, 'reorder']);
        Route::post('/bulk-status', [TeamMemberController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [TeamMemberController::class, 'bulkDelete']);
        Route::get('/', [TeamMemberController::class, 'index']);
        Route::post('/', [TeamMemberController::class, 'store']);
        Route::get('/{teamMember}', [TeamMemberController::class, 'show']);
        Route::post('/{teamMember}', [TeamMemberController::class, 'update']); // ← multipart-safe
        Route::put('/{teamMember}', [TeamMemberController::class, 'update']);
        Route::delete('/{teamMember}', [TeamMemberController::class, 'destroy']);
    });

    // Testimonials
    Route::prefix('testimonials')->group(function () {
        Route::post('/reorder', [TestimonialController::class, 'reorder']);
        Route::post('/bulk-status', [TestimonialController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [TestimonialController::class, 'bulkDelete']);
        Route::get('/', [TestimonialController::class, 'index']);
        Route::post('/', [TestimonialController::class, 'store']);
        Route::get('/{testimonial}', [TestimonialController::class, 'show']);
        Route::post('/{testimonial}', [TestimonialController::class, 'update']); // ← multipart-safe
        Route::put('/{testimonial}', [TestimonialController::class, 'update']);
        Route::delete('/{testimonial}', [TestimonialController::class, 'destroy']);
    });

    // Pricing / Engagement models
    Route::prefix('pricing-plans')->group(function () {
        Route::post('/reorder', [PricingPlanController::class, 'reorder']);
        Route::post('/bulk-status', [PricingPlanController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [PricingPlanController::class, 'bulkDelete']);
        Route::get('/', [PricingPlanController::class, 'index']);
        Route::post('/', [PricingPlanController::class, 'store']);
        Route::get('/{pricingPlan}', [PricingPlanController::class, 'show']);
        Route::post('/{pricingPlan}', [PricingPlanController::class, 'update']); // ← multipart-safe
        Route::put('/{pricingPlan}', [PricingPlanController::class, 'update']);
        Route::delete('/{pricingPlan}', [PricingPlanController::class, 'destroy']);
    });

    // Blog
    Route::prefix('blog-posts')->group(function () {
        Route::post('/bulk-status', [BlogPostController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [BlogPostController::class, 'bulkDelete']);
        Route::get('/', [BlogPostController::class, 'index']);
        Route::post('/', [BlogPostController::class, 'store']);
        Route::get('/{blogPost}', [BlogPostController::class, 'show']);
        Route::post('/{blogPost}', [BlogPostController::class, 'update']);   // ← multipart-safe (ADDED)
        Route::put('/{blogPost}',  [BlogPostController::class, 'update']);
        Route::delete('/{blogPost}', [BlogPostController::class, 'destroy']);
    });

    // Blog Comments (admin moderation) — NEW
    Route::prefix('blog-comments')->group(function () {
        Route::get('/',                         [BlogCommentController::class, 'index']);
        Route::post('/{blogComment}/approve',   [BlogCommentController::class, 'approve']);
        Route::post('/{blogComment}/unapprove', [BlogCommentController::class, 'unapprove']);
        Route::delete('/bulk-delete',           [BlogCommentController::class, 'bulkDelete']);
        Route::delete('/{blogComment}',         [BlogCommentController::class, 'destroy']);
    });

    // FAQs
    Route::prefix('faqs')->group(function () {
        Route::post('/reorder', [FaqController::class, 'reorder']);
        Route::post('/bulk-status', [FaqController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [FaqController::class, 'bulkDelete']);
        Route::get('/', [FaqController::class, 'index']);
        Route::post('/', [FaqController::class, 'store']);
        Route::get('/{faq}', [FaqController::class, 'show']);
        Route::put('/{faq}', [FaqController::class, 'update']);
        Route::delete('/{faq}', [FaqController::class, 'destroy']);
    });

    // Contact
    Route::prefix('contact-sections')->group(function () {
        Route::get('/', [ContactSectionController::class, 'index']);
        Route::post('/', [ContactSectionController::class, 'store']);
        Route::get('/{contactSection}', [ContactSectionController::class, 'show']);
        Route::put('/{contactSection}', [ContactSectionController::class, 'update']);
        Route::delete('/{contactSection}', [ContactSectionController::class, 'destroy']);
    });

    // Footer
    Route::prefix('footer-sections')->group(function () {
        Route::get('/', [FooterSectionController::class, 'index']);
        Route::post('/', [FooterSectionController::class, 'store']);
        Route::get('/{footerSection}', [FooterSectionController::class, 'show']);
        Route::put('/{footerSection}', [FooterSectionController::class, 'update']);
        Route::delete('/{footerSection}', [FooterSectionController::class, 'destroy']);
    });

    // Gallery
    Route::prefix('gallery-items')->group(function () {
        Route::post('/reorder', [GalleryItemController::class, 'reorder']);
        Route::post('/bulk-status', [GalleryItemController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [GalleryItemController::class, 'bulkDelete']);
        Route::get('/', [GalleryItemController::class, 'index']);
        Route::post('/', [GalleryItemController::class, 'store']);
        Route::get('/{galleryItem}', [GalleryItemController::class, 'show']);
        Route::post('/{galleryItem}', [GalleryItemController::class, 'update']);
        Route::put('/{galleryItem}',  [GalleryItemController::class, 'update']);
        Route::delete('/{galleryItem}', [GalleryItemController::class, 'destroy']);
    });

    // Projects
    Route::prefix('projects')->group(function () {
        Route::post('/reorder', [ProjectController::class, 'reorder']);
        Route::post('/bulk-status', [ProjectController::class, 'bulkStatus']);
        Route::delete('/bulk-delete', [ProjectController::class, 'bulkDelete']);
        Route::get('/', [ProjectController::class, 'index']);
        Route::post('/', [ProjectController::class, 'store']);
        Route::get('/{project}', [ProjectController::class, 'show']);
        Route::post('/{project}', [ProjectController::class, 'update']);
        Route::put('/{project}',  [ProjectController::class, 'update']);
        Route::delete('/{project}', [ProjectController::class, 'destroy']);
    });

    // Quote requests
    Route::prefix('quote-requests')->group(function () {
        Route::get('/stats', [QuoteRequestController::class, 'stats']);
        Route::get('/export', [QuoteRequestController::class, 'export']);
        Route::post('/{quoteRequest}/update-status', [QuoteRequestController::class, 'updateStatus']);
        Route::delete('/bulk-delete', [QuoteRequestController::class, 'bulkDelete']);
        Route::get('/', [QuoteRequestController::class, 'index']);
        Route::get('/{quoteRequest}', [QuoteRequestController::class, 'show']);
        Route::delete('/{quoteRequest}', [QuoteRequestController::class, 'destroy']);
    });

    // Landing settings
    Route::prefix('landing-settings')->group(function () {
        Route::post('/bulk-update', [LandingSettingController::class, 'bulkUpdate']);
        Route::post('/reset', [LandingSettingController::class, 'reset']);
        Route::get('/', [LandingSettingController::class, 'index']);
        Route::get('/{landingSetting}', [LandingSettingController::class, 'show']);
        Route::put('/{landingSetting}', [LandingSettingController::class, 'update']);
    });
});
