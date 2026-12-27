<?php

namespace App\Enum;

use App\Enum\Attributes\Description;
use App\Enum\Attributes\EnumAttributes;

enum PermissionEnum: string
{
    use EnumAttributes;

    #[Description('View dashboard')]
    case DashboardView = 'dashboard.view';

    #[Description('View permissions')]
    case PermissionsView = 'permissions.view';

    #[Description('View users')]
    case UsersView = 'users.view';
    #[Description('Create users')]
    case UsersCreate = 'users.create';
    #[Description('Update users')]
    case UsersUpdate = 'users.update';
    #[Description('Delete users')]
    case UsersDelete = 'users.delete';

    #[Description('View roles')]
    case RolesView = 'roles.view';
    #[Description('Create roles')]
    case RolesCreate = 'roles.create';
    #[Description('Update roles')]
    case RolesUpdate = 'roles.update';
    #[Description('Delete roles')]
    case RolesDelete = 'roles.delete';

    #[Description('View notifications')]
    case NotificationsView = 'notifications.view';
    #[Description('Mark all notifications as read')]
    case NotificationsMarkRead = 'notifications.mark_read';

    #[Description('View entities')]
    case EntitiesView = 'entities.view';
    #[Description('Create entities')]
    case EntitiesCreate = 'entities.create';
    #[Description('Update entities')]
    case EntitiesUpdate = 'entities.update';
    #[Description('Delete entities')]
    case EntitiesDelete = 'entities.delete';

    #[Description('View services')]
    case ServicesView = 'services.view';
    #[Description('Create services')]
    case ServicesCreate = 'services.create';
    #[Description('Update services')]
    case ServicesUpdate = 'services.update';
    #[Description('Delete services')]
    case ServicesDelete = 'services.delete';
    #[Description('Set up service page content')]
    case ServicesPage = 'services.page';

    #[Description('View solutions')]
    case SolutionsView = 'solutions.view';
    #[Description('Create solutions')]
    case SolutionsCreate = 'solutions.create';
    #[Description('Update solutions')]
    case SolutionsUpdate = 'solutions.update';
    #[Description('Delete solutions')]
    case SolutionsDelete = 'solutions.delete';
    #[Description('Set up solution page content')]
    case SolutionsPage = 'solutions.page';
    #[Description('View industries')]
    case IndustriesView = 'industries.view';
    #[Description('Create industries')]
    case IndustriesCreate = 'industries.create';
    #[Description('Update industries')]
    case IndustriesUpdate = 'industries.update';
    #[Description('Delete industries')]
    case IndustriesDelete = 'industries.delete';
    #[Description('Set up industry page content')]
    case IndustriesPage = 'industries.page';

    #[Description('View pages')]
    case PagesView = 'pages.view';
    #[Description('Create pages')]
    case PagesCreate = 'pages.create';
    #[Description('Update pages')]
    case PagesUpdate = 'pages.update';
    #[Description('Delete pages')]
    case PagesDelete = 'pages.delete';
    #[Description('Activate or deactivate pages')]
    case PagesChangeStatus = 'pages.change_status';

    #[Description('View programs')]
    case ProgramsView = 'programs.view';
    #[Description('Create programs')]
    case ProgramsCreate = 'programs.create';
    #[Description('Update programs')]
    case ProgramsUpdate = 'programs.update';
    #[Description('Delete programs')]
    case ProgramsDelete = 'programs.delete';

    #[Description('View divisions')]
    case DivisionsView = 'divisions.view';
    #[Description('Create divisions')]
    case DivisionsCreate = 'divisions.create';
    #[Description('Update divisions')]
    case DivisionsUpdate = 'divisions.update';
    #[Description('Delete divisions')]
    case DivisionsDelete = 'divisions.delete';

    #[Description('View programme groups')]
    case ProgrammeGroupsView = 'programme_groups.view';
    #[Description('Create programme groups')]
    case ProgrammeGroupsCreate = 'programme_groups.create';
    #[Description('Update programme groups')]
    case ProgrammeGroupsUpdate = 'programme_groups.update';
    #[Description('Delete programme groups')]
    case ProgrammeGroupsDelete = 'programme_groups.delete';

    #[Description('View training enquiries')]
    case TrainingEnquiriesView = 'training_enquiries.view';
    #[Description('Update training enquiries')]
    case TrainingEnquiriesUpdate = 'training_enquiries.update';
    #[Description('Delete training enquiries')]
    case TrainingEnquiriesDelete = 'training_enquiries.delete';

    #[Description('View contact submissions')]
    case ContactSubmissionsView = 'contact_submissions.view';
    #[Description('Delete contact submissions')]
    case ContactSubmissionsDelete = 'contact_submissions.delete';

    #[Description('View news category')]
    case NewsCategoryView = 'news_category.view';
    #[Description('Create news category')]
    case NewsCategoryCreate = 'news_category.create';
    #[Description('Update news category')]
    case NewsCategoryUpdate = 'news_category.update';
    #[Description('Delete news category')]
    case NewsCategoryDelete = 'news_category.delete';

    #[Description('View news')]
    case NewsView = 'news.view';
    #[Description('Create news')]
    case NewsCreate = 'news.create';
    #[Description('Update news')]
    case NewsUpdate = 'news.update';
    #[Description('Delete news')]
    case NewsDelete = 'news.delete';
    #[Description('Upload news editor images')]
    case NewsUploadImage = 'news.upload_image';

    #[Description('View social link')]
    case SocialLinkView = 'social_link.view';
    #[Description('Update social link')]
    case SocialLinkUpdate = 'social_link.update';

    #[Description('View island reach location')]
    case IslandReachLocationView = 'island_reach_location.view';
    #[Description('Create island reach location')]
    case IslandReachLocationCreate = 'island_reach_location.create';
    #[Description('Update island reach location')]
    case IslandReachLocationUpdate = 'island_reach_location.update';
    #[Description('Delete island reach location')]
    case IslandReachLocationDelete = 'island_reach_location.delete';

    #[Description('View basic SEO')]
    case BasicSeoView = 'basic_seo.view';
    #[Description('Update basic SEO')]
    case BasicSeoUpdate = 'basic_seo.update';

    #[Description('View global settings')]
    case GlobalSettingsView = 'global_settings.view';
    #[Description('Update global settings')]
    case GlobalSettingsUpdate = 'global_settings.update';

    #[Description('View sitemap')]
    case SitemapView = 'sitemap.view';
    #[Description('Update sitemap')]
    case SitemapUpdate = 'sitemap.update';
    #[Description('Regenerate sitemap')]
    case SitemapRegenerate = 'sitemap.regenerate';

    #[Description('View URL redirects')]
    case UrlRedirectsView = 'url_redirects.view';
    #[Description('Create URL redirects')]
    case UrlRedirectsCreate = 'url_redirects.create';
    #[Description('Update URL redirects')]
    case UrlRedirectsUpdate = 'url_redirects.update';
    #[Description('Delete URL redirects')]
    case UrlRedirectsDelete = 'url_redirects.delete';

    #[Description('View profile')]
    case ProfileView = 'profile.view';
    #[Description('Update profile')]
    case ProfileUpdate = 'profile.update';
    #[Description('Delete profile')]
    case ProfileDelete = 'profile.delete';

    public function guard(): string
    {
        return 'web';
    }

    public function middleware(): string
    {
        return 'permission:'.$this->value;
    }

    /** @return list<string> */
    public function routes(): array
    {
        return match ($this) {
            self::DashboardView => ['dashboard'],
            self::PermissionsView => ['backend.permissions.index'],
            self::UsersView => ['backend.users.index'],
            self::UsersCreate => ['backend.users.store'],
            self::UsersUpdate => ['backend.users.update'],
            self::UsersDelete => ['backend.users.destroy'],
            self::RolesView => ['backend.roles.index'],
            self::RolesCreate => ['backend.roles.store'],
            self::RolesUpdate => ['backend.roles.update'],
            self::RolesDelete => ['backend.roles.destroy'],
            self::NotificationsView => ['backend.notifications.index', 'backend.notifications.open'],
            self::NotificationsMarkRead => ['backend.notifications.read-all'],
            self::EntitiesView => ['backend.entities.index', 'backend.entities.image'],
            self::EntitiesCreate => ['backend.entities.store'],
            self::EntitiesUpdate => ['backend.entities.update', 'backend.entities.edit'],
            self::EntitiesDelete => ['backend.entities.destroy'],
            self::ServicesView => ['backend.services.index', 'backend.services.image'],
            self::ServicesCreate => ['backend.services.store'],
            self::ServicesUpdate => ['backend.services.update'],
            self::ServicesDelete => ['backend.services.destroy'],
            self::ServicesPage => ['backend.services.page'],
            self::SolutionsView => ['backend.solutions.index'],
            self::SolutionsCreate => ['backend.solutions.store'],
            self::SolutionsUpdate => ['backend.solutions.update'],
            self::SolutionsDelete => ['backend.solutions.destroy'],
            self::SolutionsPage => ['backend.solutions.page'],
            self::IndustriesView => ['backend.industries.index'],
            self::IndustriesCreate => ['backend.industries.store'],
            self::IndustriesUpdate => ['backend.industries.update'],
            self::IndustriesDelete => ['backend.industries.destroy'],
            self::IndustriesPage => ['backend.industries.page'],
            self::PagesView => ['backend.pages.index', 'backend.pages.image'],
            self::PagesCreate => ['backend.pages.store'],
            self::PagesUpdate => ['backend.pages.update', 'backend.pages.edit'],
            self::PagesDelete => ['backend.pages.destroy'],
            self::PagesChangeStatus => ['backend.pages.active'],
            self::ProgramsView => ['backend.programs.index'],
            self::ProgramsCreate => ['backend.programs.store'],
            self::ProgramsUpdate => ['backend.programs.update'],
            self::ProgramsDelete => ['backend.programs.destroy'],
            self::DivisionsView => ['backend.divisions.index'],
            self::DivisionsCreate => ['backend.divisions.store'],
            self::DivisionsUpdate => ['backend.divisions.update'],
            self::DivisionsDelete => ['backend.divisions.destroy'],
            self::ProgrammeGroupsView => ['backend.programme-groups.index'],
            self::ProgrammeGroupsCreate => ['backend.programme-groups.store'],
            self::ProgrammeGroupsUpdate => ['backend.programme-groups.update'],
            self::ProgrammeGroupsDelete => ['backend.programme-groups.destroy'],
            self::TrainingEnquiriesView => ['backend.training-enquiries.index'],
            self::TrainingEnquiriesUpdate => ['backend.training-enquiries.update'],
            self::TrainingEnquiriesDelete => ['backend.training-enquiries.destroy'],
            self::ContactSubmissionsView => ['backend.contact-submissions.index', 'backend.contact-submissions.show'],
            self::ContactSubmissionsDelete => ['backend.contact-submissions.destroy'],
            self::NewsCategoryView => ['backend.news-category.index'],
            self::NewsCategoryCreate => ['backend.news-category.store'],
            self::NewsCategoryUpdate => ['backend.news-category.update'],
            self::NewsCategoryDelete => ['backend.news-category.destroy'],
            self::NewsView => ['backend.news.index', 'backend.news.image'],
            self::NewsCreate => ['backend.news.store'],
            self::NewsUpdate => ['backend.news.update', 'backend.news.edit'],
            self::NewsDelete => ['backend.news.destroy'],
            self::NewsUploadImage => ['backend.news.editor-images.store'],
            self::SocialLinkView => ['backend.social-link.index'],
            self::SocialLinkUpdate => ['backend.social-link.update'],
            self::IslandReachLocationView => ['backend.island-reach-location.index'],
            self::IslandReachLocationCreate => ['backend.island-reach-location.store'],
            self::IslandReachLocationUpdate => ['backend.island-reach-location.update'],
            self::IslandReachLocationDelete => ['backend.island-reach-location.destroy'],
            self::BasicSeoView => ['backend.basic-seo.index', 'backend.basic-seo.image'],
            self::BasicSeoUpdate => ['backend.basic-seo.update'],
            self::GlobalSettingsView => ['backend.global-settings.index', 'backend.global-settings.image'],
            self::GlobalSettingsUpdate => ['backend.global-settings.update'],
            self::SitemapView => ['backend.sitemap.index'],
            self::SitemapUpdate => ['backend.sitemap.update'],
            self::SitemapRegenerate => ['backend.sitemap.regenerate'],
            self::UrlRedirectsView => ['backend.url-redirects.index'],
            self::UrlRedirectsCreate => ['backend.url-redirects.store'],
            self::UrlRedirectsUpdate => ['backend.url-redirects.update'],
            self::UrlRedirectsDelete => ['backend.url-redirects.destroy'],
            self::ProfileView => ['backend.profile.edit'],
            self::ProfileUpdate => ['backend.profile.update'],
            self::ProfileDelete => ['backend.profile.destroy'],
        };
    }
}
