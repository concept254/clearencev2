import {
    Briefcase, FileText, CircleHelp, Quote, MapPin, Users, Download, Images, Menu, ArrowRightLeft, Globe, Tags, Mail, UserCog, Send,
} from 'lucide-vue-next';

// Sidebar / page-header icon for each admin resource (see app/Admin/Registry.php)
export const resourceIcons = {
    services: Briefcase, pages: FileText, faqs: CircleHelp, testimonials: Quote, branches: MapPin, team: Users, downloads: Download,
    slides: Images, 'menu-items': Menu, redirects: ArrowRightLeft, countries: Globe, 'service-types': Tags, subscribers: Send,
    'email-templates': Mail, users: UserCog,
};
