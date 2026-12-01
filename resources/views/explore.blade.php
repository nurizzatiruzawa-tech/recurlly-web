<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
            searchQuery: '',
            selectedCategory: 'All',
            quickFilter: 'all', // 'all' | 'trial' | 'budget'
            billingCycle: 'monthly', // 'monthly' | 'annually'
            selectedApp: null,
            selectedTierIndex: 0,
            isSubmitting: false,

            apps: [
                {
                    id: 'netflix',
                    name: 'Netflix',
                    category: 'Entertainment',
                    basePrice: 15.49,
                    cardColor: '#E50914',
                    iconBg: 'bg-red-600/20 text-red-500 border-red-500/30',
                    rating: 4.8,
                    reviewCount: '240M+ users',
                    trialBadge: 'No Free Trial',
                    hasFreeTrial: false,
                    popularTag: 'Most Popular',
                    description: 'Stream award-winning movies, TV series, documentaries, and mobile games on any device.',
                    officialUrl: 'https://www.netflix.com',
                    features: [
                        'Ultra HD 4K available',
                        'Download on 4 devices',
                        'Spatial audio support',
                        'No ads on Standard/Premium'
                    ],
                    tiers: [
                        { name: 'Standard with Ads', priceMonthly: 6.99, priceAnnually: 69.90, features: '1080p, 2 supported devices' },
                        { name: 'Standard', priceMonthly: 15.49, priceAnnually: 154.90, features: '1080p, ad-free, 2 devices, downloads' },
                        { name: 'Premium', priceMonthly: 22.99, priceAnnually: 229.90, features: '4K HDR, spatial audio, 4 devices' },
                    ]
                },
                {
                    id: 'chatgpt',
                    name: 'OpenAI ChatGPT Plus',
                    category: 'AI & Tech',
                    basePrice: 20.00,
                    cardColor: '#10A37F',
                    iconBg: 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                    rating: 4.9,
                    reviewCount: '180M+ users',
                    trialBadge: 'Free Tier Available',
                    hasFreeTrial: true,
                    popularTag: 'Trending AI',
                    description: 'Get access to GPT-4o, Advanced Voice mode, custom GPTs, Canvas, DALL-E 3 image generation, and priority access.',
                    officialUrl: 'https://chatgpt.com',
                    features: [
                        'GPT-4o unlimited intelligence',
                        'Advanced Voice Mode',
                        'Canvas writing & coding workspace',
                        'DALL-E image generation'
                    ],
                    tiers: [
                        { name: 'Free', priceMonthly: 0.00, priceAnnually: 0.00, features: 'Standard GPT-4o with rate limits' },
                        { name: 'Plus', priceMonthly: 20.00, priceAnnually: 200.00, features: '5x higher limit, Advanced Voice, Canvas' },
                        { name: 'Pro', priceMonthly: 200.00, priceAnnually: 2000.00, features: 'Unlimited o1 reasoning, priority compute' },
                    ]
                },
                {
                    id: 'spotify',
                    name: 'Spotify Premium',
                    category: 'Music',
                    basePrice: 5.99,
                    cardColor: '#1DB954',
                    iconBg: 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                    rating: 4.9,
                    reviewCount: '600M+ users',
                    trialBadge: '1-Month Free',
                    hasFreeTrial: true,
                    popularTag: 'Best for Music',
                    description: 'Play millions of songs, playlists, and podcasts offline and completely ad-free in high fidelity.',
                    officialUrl: 'https://www.spotify.com',
                    features: [
                        'Ad-free music listening',
                        'Download to listen offline',
                        'Play songs in any order',
                        'High audio quality'
                    ],
                    tiers: [
                        { name: 'Student', priceMonthly: 2.99, priceAnnually: 29.90, features: '1 verified student account' },
                        { name: 'Individual', priceMonthly: 5.99, priceAnnually: 59.90, features: '1 account, ad-free, offline' },
                        { name: 'Duo', priceMonthly: 7.99, priceAnnually: 79.90, features: '2 accounts living under one roof' },
                        { name: 'Family', priceMonthly: 10.99, priceAnnually: 109.90, features: 'Up to 6 accounts, Spotify Kids' },
                    ]
                },
                {
                    id: 'claude',
                    name: 'Claude Pro (Anthropic)',
                    category: 'AI & Tech',
                    basePrice: 20.00,
                    cardColor: '#D97706',
                    iconBg: 'bg-amber-500/20 text-amber-400 border-amber-500/30',
                    rating: 4.9,
                    reviewCount: 'Top AI Benchmark',
                    trialBadge: 'Free Tier Available',
                    hasFreeTrial: true,
                    popularTag: 'Top AI Benchmark',
                    description: 'Next-generation AI assistant by Anthropic. Features Claude 3.7 Sonnet with hybrid extended thinking and interactive Artifacts.',
                    officialUrl: 'https://claude.ai',
                    features: [
                        '5x more usage than free tier',
                        'Priority access during high-traffic periods',
                        'Early access to new models',
                        'Artifacts live previewing'
                    ],
                    tiers: [
                        { name: 'Free', priceMonthly: 0.00, priceAnnually: 0.00, features: 'Claude 3.5 Haiku & limited Sonnet' },
                        { name: 'Pro', priceMonthly: 20.00, priceAnnually: 200.00, features: 'Claude 3.7 Sonnet, extended thinking, 5x limit' },
                        { name: 'Team', priceMonthly: 30.00, priceAnnually: 300.00, features: 'Collaboration, higher caps, central billing' },
                    ]
                },
                {
                    id: 'disney',
                    name: 'Disney+ Hotstar',
                    category: 'Entertainment',
                    basePrice: 13.99,
                    cardColor: '#0063E5',
                    iconBg: 'bg-blue-600/20 text-blue-400 border-blue-500/30',
                    rating: 4.7,
                    reviewCount: '150M+ users',
                    trialBadge: '7-Day Free Trial',
                    hasFreeTrial: true,
                    popularTag: 'Exclusive Series',
                    description: 'The exclusive streaming home of Disney, Pixar, Marvel, Star Wars, National Geographic, and premier Asian dramas.',
                    officialUrl: 'https://www.disneyplus.com',
                    features: [
                        'Exclusive Marvel & Star Wars series',
                        'IMAX Enhanced on select titles',
                        'Up to 4 concurrent streams',
                        'Unlimited downloads'
                    ],
                    tiers: [
                        { name: 'Basic', priceMonthly: 7.99, priceAnnually: 79.90, features: 'With ads, 1080p, 1 device' },
                        { name: 'Premium Monthly', priceMonthly: 13.99, priceAnnually: 139.99, features: '4K UHD, HDR10, Dolby Atmos, 4 devices' },
                    ]
                },
                {
                    id: 'youtube',
                    name: 'YouTube Premium',
                    category: 'Entertainment',
                    basePrice: 13.99,
                    cardColor: '#FF0000',
                    iconBg: 'bg-red-600/20 text-red-400 border-red-500/30',
                    rating: 4.9,
                    reviewCount: '100M+ users',
                    trialBadge: '1-Month Free',
                    hasFreeTrial: true,
                    popularTag: 'Great Value',
                    description: 'Enjoy uninterrupted ad-free YouTube videos, background play while using other apps, and full YouTube Music Premium included.',
                    officialUrl: 'https://www.youtube.com/premium',
                    features: [
                        'No ads before or during videos',
                        'Background play on mobile',
                        'YouTube Music Premium included',
                        'Offline downloads'
                    ],
                    tiers: [
                        { name: 'Student', priceMonthly: 7.99, priceAnnually: 79.90, features: '1 student account with music' },
                        { name: 'Individual', priceMonthly: 13.99, priceAnnually: 139.90, features: '1 account, ad-free videos & music' },
                        { name: 'Family', priceMonthly: 22.99, priceAnnually: 229.90, features: 'Up to 5 family members (ages 13+)' },
                    ]
                },
                {
                    id: 'canva',
                    name: 'Canva Pro',
                    category: 'Design',
                    basePrice: 12.99,
                    cardColor: '#00C4CC',
                    iconBg: 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30',
                    rating: 4.8,
                    reviewCount: '170M+ users',
                    trialBadge: '30-Day Free Trial',
                    hasFreeTrial: true,
                    popularTag: 'Creator Choice',
                    description: 'Empower your creative process with 100M+ premium stock photos, graphics, videos, Magic AI Studio tools, and Brand Kits.',
                    officialUrl: 'https://www.canva.com',
                    features: [
                        'Magic Resize & Background Remover',
                        '100M+ premium photos and videos',
                        'Brand Kit with fonts and logos',
                        '1TB cloud storage'
                    ],
                    tiers: [
                        { name: 'Pro', priceMonthly: 12.99, priceAnnually: 119.99, features: '1 person, unlimited premium assets' },
                        { name: 'Teams', priceMonthly: 14.99, priceAnnually: 149.90, features: 'Minimum 3 team members, team workflows' },
                    ]
                },
                {
                    id: 'figma',
                    name: 'Figma Professional',
                    category: 'Design',
                    basePrice: 15.00,
                    cardColor: '#A259FF',
                    iconBg: 'bg-purple-500/20 text-purple-400 border-purple-500/30',
                    rating: 4.9,
                    reviewCount: 'Industry Standard',
                    trialBadge: 'Free Starter Tier',
                    hasFreeTrial: true,
                    popularTag: 'UI Standard',
                    description: 'The collaborative interface design tool of choice for tech companies. Wireframe, prototype, design system library, and Dev Mode.',
                    officialUrl: 'https://www.figma.com',
                    features: [
                        'Unlimited Figma files & version history',
                        'Shared team design libraries',
                        'Dev Mode inspection & code snippets',
                        'Audio and cursor chat'
                    ],
                    tiers: [
                        { name: 'Starter', priceMonthly: 0.00, priceAnnually: 0.00, features: '3 Figma & 3 FigJam files' },
                        { name: 'Professional', priceMonthly: 15.00, priceAnnually: 144.00, features: 'Unlimited files, shared team libraries' },
                        { name: 'Organization', priceMonthly: 45.00, priceAnnually: 450.00, features: 'Org-wide design systems, SSO' },
                    ]
                },
                {
                    id: 'notion',
                    name: 'Notion Plus',
                    category: 'Productivity',
                    basePrice: 12.00,
                    cardColor: '#EFE8DE',
                    iconBg: 'bg-slate-500/20 text-white border-slate-500/30',
                    rating: 4.8,
                    reviewCount: '35M+ users',
                    trialBadge: 'Free Tier Available',
                    hasFreeTrial: true,
                    popularTag: 'Connected Workspace',
                    description: 'The connected workspace where better, faster work happens. Manage projects, roadmaps, notes, wikis, and team databases.',
                    officialUrl: 'https://www.notion.so',
                    features: [
                        'Unlimited blocks for teams',
                        'Unlimited file uploads',
                        '30-day page history',
                        'Invite up to 100 guests'
                    ],
                    tiers: [
                        { name: 'Free', priceMonthly: 0.00, priceAnnually: 0.00, features: 'Collaborative workspace, 5MB file upload' },
                        { name: 'Plus', priceMonthly: 12.00, priceAnnually: 120.00, features: 'Unlimited blocks, unlimited file upload' },
                        { name: 'Business', priceMonthly: 18.00, priceAnnually: 180.00, features: 'SAML SSO, private teamspaces' },
                    ]
                },
                {
                    id: 'apple',
                    name: 'Apple One',
                    category: 'Entertainment',
                    basePrice: 19.95,
                    cardColor: '#E2E8F0',
                    iconBg: 'bg-slate-300/20 text-slate-200 border-white/20',
                    rating: 4.8,
                    reviewCount: 'Apple Ecosystem',
                    trialBadge: '1-Month Free',
                    hasFreeTrial: true,
                    popularTag: 'All-in-One Bundle',
                    description: 'Bundle Apple Music, Apple TV+, Apple Arcade, and iCloud+ into one simple monthly subscription with massive savings.',
                    officialUrl: 'https://www.apple.com/apple-one/',
                    features: [
                        'Apple Music (100M+ songs lossless)',
                        'Apple TV+ award-winning originals',
                        'Apple Arcade (200+ games, no ads)',
                        '50GB to 2TB iCloud+ storage'
                    ],
                    tiers: [
                        { name: 'Individual', priceMonthly: 19.95, priceAnnually: 199.50, features: 'Music, TV+, Arcade, 50GB iCloud+' },
                        { name: 'Family', priceMonthly: 25.95, priceAnnually: 259.50, features: 'Share with up to 5 people, 200GB iCloud+' },
                        { name: 'Premier', priceMonthly: 37.95, priceAnnually: 379.50, features: 'Adds News+, Fitness+, 2TB iCloud+' },
                    ]
                },
                {
                    id: 'google',
                    name: 'Google One',
                    category: 'Cloud',
                    basePrice: 1.99,
                    cardColor: '#4285F4',
                    iconBg: 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                    rating: 4.8,
                    reviewCount: '100M+ subscribers',
                    trialBadge: 'Free 15GB Included',
                    hasFreeTrial: true,
                    popularTag: 'Best Budget',
                    description: 'Expanded cloud storage across Google Drive, Gmail, and Google Photos, seamless phone backup, and Gemini AI access.',
                    officialUrl: 'https://one.google.com',
                    features: [
                        'Shared storage with up to 5 family members',
                        'Full-resolution Google Photos backup',
                        'Google Store 10% back on 2TB+',
                        'Gemini Advanced on AI Premium'
                    ],
                    tiers: [
                        { name: 'Basic (100GB)', priceMonthly: 1.99, priceAnnually: 19.99, features: '100GB cloud storage, family sharing' },
                        { name: 'Standard (200GB)', priceMonthly: 2.99, priceAnnually: 29.99, features: '200GB cloud storage, extra benefits' },
                        { name: 'Premium (2TB)', priceMonthly: 9.99, priceAnnually: 99.99, features: '2TB storage, Workspace premium features' },
                    ]
                },
                {
                    id: 'icloud',
                    name: 'Apple iCloud+',
                    category: 'Cloud',
                    basePrice: 2.99,
                    cardColor: '#38BDF8',
                    iconBg: 'bg-sky-500/20 text-sky-400 border-sky-500/30',
                    rating: 4.7,
                    reviewCount: 'iOS Native',
                    trialBadge: 'Free 5GB Included',
                    hasFreeTrial: true,
                    popularTag: 'Cloud Sync',
                    description: 'Keep your photos, files, and device backups safe, secure, and up to date automatically across all your Apple devices.',
                    officialUrl: 'https://www.apple.com/icloud/',
                    features: [
                        'iCloud Private Relay privacy browsing',
                        'Hide My Email disposable aliases',
                        'Custom Email Domain',
                        'HomeKit Secure Video support'
                    ],
                    tiers: [
                        { name: '50GB', priceMonthly: 0.99, priceAnnually: 9.90, features: '50GB storage, 1 HomeKit camera' },
                        { name: '200GB', priceMonthly: 2.99, priceAnnually: 29.90, features: '200GB storage, 5 HomeKit cameras' },
                        { name: '2TB', priceMonthly: 9.99, priceAnnually: 99.90, features: '2TB storage, unlimited cameras' },
                    ]
                },
                {
                    id: 'github',
                    name: 'GitHub Copilot',
                    category: 'Productivity',
                    basePrice: 10.00,
                    cardColor: '#22C55E',
                    iconBg: 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                    rating: 4.8,
                    reviewCount: '1.3M+ developers',
                    trialBadge: '30-Day Free Trial',
                    hasFreeTrial: true,
                    popularTag: 'AI Code Assistant',
                    description: 'The world\'s most widely adopted AI developer tool. Turn natural language prompts into code across dozens of languages in VS Code.',
                    officialUrl: 'https://github.com/features/copilot',
                    features: [
                        'Real-time code completions',
                        'Copilot Chat in your editor',
                        'Pull Request summaries',
                        'Security vulnerability filters'
                    ],
                    tiers: [
                        { name: 'Individual', priceMonthly: 10.00, priceAnnually: 100.00, features: 'Code completions & in-editor chat' },
                        { name: 'Business', priceMonthly: 19.00, priceAnnually: 190.00, features: 'Org management, policy controls' },
                    ]
                },
                {
                    id: 'xbox',
                    name: 'Xbox Game Pass',
                    category: 'Entertainment',
                    basePrice: 14.99,
                    cardColor: '#107C10',
                    iconBg: 'bg-green-600/20 text-green-400 border-green-500/30',
                    rating: 4.9,
                    reviewCount: '34M+ gamers',
                    trialBadge: '14-Day Trial for $1',
                    hasFreeTrial: true,
                    popularTag: 'Gamers Choice',
                    description: 'Play hundreds of high-quality console and PC games, brand-new day-one titles, EA Play membership, and cloud gaming.',
                    officialUrl: 'https://www.xbox.com/gamepass',
                    features: [
                        'Play brand-new games on day one',
                        'Hundreds of console & PC titles',
                        'Cloud Gaming on phones and tablets',
                        'EA Play membership included'
                    ],
                    tiers: [
                        { name: 'Core', priceMonthly: 9.99, priceAnnually: 99.90, features: 'Online multiplayer + 25 games' },
                        { name: 'Ultimate', priceMonthly: 19.99, priceAnnually: 199.90, features: 'Console + PC + Cloud + EA Play' },
                    ]
                },
                {
                    id: 'playstation',
                    name: 'PlayStation Plus',
                    category: 'Entertainment',
                    basePrice: 9.99,
                    cardColor: '#003791',
                    iconBg: 'bg-blue-700/20 text-blue-400 border-blue-500/30',
                    rating: 4.7,
                    reviewCount: '47M+ players',
                    trialBadge: '7-Day Free Trial',
                    hasFreeTrial: true,
                    popularTag: 'PlayStation',
                    description: 'Enhance your PlayStation experience with online multiplayer, monthly games to keep, and exclusive PS Store discounts.',
                    officialUrl: 'https://www.playstation.com/ps-plus/',
                    features: [
                        'Monthly games included',
                        'Online multiplayer access',
                        'Exclusive PS Store discounts',
                        'Cloud storage for game saves'
                    ],
                    tiers: [
                        { name: 'Essential', priceMonthly: 9.99, priceAnnually: 79.99, features: 'Monthly games, online play, discounts' },
                        { name: 'Extra', priceMonthly: 14.99, priceAnnually: 134.99, features: 'Adds Game Catalog with 400+ games' },
                    ]
                },
                {
                    id: 'midjourney',
                    name: 'Midjourney AI',
                    category: 'Design',
                    basePrice: 10.00,
                    cardColor: '#6366F1',
                    iconBg: 'bg-indigo-500/20 text-indigo-400 border-indigo-500/30',
                    rating: 4.8,
                    reviewCount: 'Creative Standard',
                    trialBadge: 'No Free Trial',
                    hasFreeTrial: false,
                    popularTag: 'Generative Art',
                    description: 'State-of-the-art generative AI platform for creating photorealistic art, conceptual illustrations, and design mockups.',
                    officialUrl: 'https://www.midjourney.com',
                    features: [
                        'Photorealistic image synthesis v6',
                        'Fast GPU generation hours',
                        'General commercial terms',
                        'Access to member gallery'
                    ],
                    tiers: [
                        { name: 'Basic', priceMonthly: 10.00, priceAnnually: 96.00, features: '3.3 Fast GPU hours/month' },
                        { name: 'Standard', priceMonthly: 30.00, priceAnnually: 288.00, features: '15 Fast GPU hours + unlimited Relax' },
                    ]
                },
                {
                    id: 'prime',
                    name: 'Amazon Prime Video',
                    category: 'Entertainment',
                    basePrice: 8.99,
                    cardColor: '#00A8E1',
                    iconBg: 'bg-sky-500/20 text-sky-400 border-sky-500/30',
                    rating: 4.6,
                    reviewCount: '200M+ members',
                    trialBadge: '30-Day Free Trial',
                    hasFreeTrial: true,
                    popularTag: 'Prime Originals',
                    description: 'Watch blockbuster movies, Amazon Original series, live sports, and award-winning entertainment across all devices.',
                    officialUrl: 'https://www.primevideo.com',
                    features: [
                        'Prime Video Originals and Exclusives',
                        '4K UHD HDR with Dolby Vision',
                        'X-Ray for cast & trivia info',
                        'Offline downloads on mobile'
                    ],
                    tiers: [
                        { name: 'Prime Video Only', priceMonthly: 8.99, priceAnnually: 89.90, features: 'Unlimited streaming on 3 screens' },
                        { name: 'Full Amazon Prime', priceMonthly: 14.99, priceAnnually: 139.00, features: 'Video + Free 1-Day Delivery + Music' },
                    ]
                },
                {
                    id: 'adobe',
                    name: 'Adobe Creative Cloud',
                    category: 'Design',
                    basePrice: 77.49,
                    cardColor: '#FF0000',
                    iconBg: 'bg-red-500/20 text-red-400 border-red-500/30',
                    rating: 4.7,
                    reviewCount: 'Industry Standard',
                    trialBadge: '7-Day Free Trial',
                    hasFreeTrial: true,
                    popularTag: 'Creative Suite',
                    description: 'Full suite of creative software including Photoshop, Illustrator, Premiere Pro, InDesign, and Acrobat.',
                    officialUrl: 'https://www.adobe.com',
                    features: [
                        '20+ creative desktop and mobile apps',
                        '100GB cloud storage & Adobe Fonts',
                        'Generative AI credits for Firefly',
                        'Portfolio and Behance integration'
                    ],
                    tiers: [
                        { name: 'Photography', priceMonthly: 19.99, priceAnnually: 199.90, features: 'Photoshop, Lightroom + 20GB cloud' },
                        { name: 'Single App', priceMonthly: 34.49, priceAnnually: 344.90, features: 'One app (e.g. Premiere Pro) + 100GB' },
                        { name: 'All Apps', priceMonthly: 77.49, priceAnnually: 774.90, features: 'Full 20+ app suite + 100GB' },
                    ]
                }
            ],

            // Get tier price according to cycle
            getTierPrice(tier) {
                if (!tier) return 0;
                return this.billingCycle === 'monthly' ? tier.priceMonthly : tier.priceAnnually;
            },

            // Formatted price string for an app's base / selected plan
            formatPrice(app, tier = null) {
                const targetTier = tier || (app.tiers && app.tiers[0]);
                const price = this.getTierPrice(targetTier);
                return $store.recurly.formatCurrency(price);
            },

            // Filtered catalog
            get filteredApps() {
                const q = this.searchQuery.toLowerCase().trim();
                return this.apps.filter(app => {
                    const matchesSearch = !q ||
                        app.name.toLowerCase().includes(q) ||
                        app.category.toLowerCase().includes(q) ||
                        app.description.toLowerCase().includes(q);

                    const matchesCategory = this.selectedCategory === 'All' ||
                        app.category.toLowerCase() === this.selectedCategory.toLowerCase();

                    let matchesQuick = true;
                    if (this.quickFilter === 'trial') {
                        matchesQuick = app.hasFreeTrial;
                    } else if (this.quickFilter === 'budget') {
                        matchesQuick = app.basePrice <= 10.0;
                    }

                    return matchesSearch && matchesCategory && matchesQuick;
                });
            },

            // Open app plan selection modal (Matches Spotify / Claude screenshots!)
            openAppModal(app, tierIdx = 0) {
                this.selectedApp = app;
                this.selectedTierIndex = tierIdx;
            },

            closeAppModal() {
                this.selectedApp = null;
                this.selectedTierIndex = 0;
            },

            // 1-Click direct add from Modal
            async addFromModal() {
                if (!this.selectedApp) return;
                this.isSubmitting = true;
                const tier = this.selectedApp.tiers[this.selectedTierIndex] || this.selectedApp.tiers[0];
                const price = this.getTierPrice(tier);
                const cycle = this.billingCycle === 'monthly' ? 'monthly' : 'yearly';

                try {
                    await $store.recurly.quickAddExploreApp({
                        name: `${this.selectedApp.name} (${tier.name})`,
                        price: price,
                        currency: $store.recurly.currency,
                        category: this.selectedApp.category,
                        billingCycle: cycle,
                        paymentMethod: 'Visa •••• 4242',
                        cardColor: this.selectedApp.cardColor,
                        notes: `${tier.name} plan • Added from Explore catalog`,
                    });
                    this.closeAppModal();
                } catch (e) {
                    console.error(e);
                } finally {
                    this.isSubmitting = false;
                }
            },

            // Open full edit modal prefilled so user can customize fields
            customizeFromModal() {
                if (!this.selectedApp) return;
                const app = this.selectedApp;
                const tier = app.tiers[this.selectedTierIndex] || app.tiers[0];
                const price = this.getTierPrice(tier);
                const cycle = this.billingCycle === 'monthly' ? 'monthly' : 'yearly';

                this.closeAppModal();
                $store.recurly.openCreateModal({
                    name: `${app.name} (${tier.name})`,
                    price: price,
                    currency: $store.recurly.currency,
                    category: app.category,
                    billingCycle: cycle,
                    paymentMethod: 'Visa •••• 4242',
                    cardColor: app.cardColor,
                    notes: `${tier.name} plan (${tier.features})`,
                });
            },

            // Direct add from card button
            async quickAddFromCard(app) {
                this.openAppModal(app, 0);
            }
         }">

        <!-- ======================================================== -->
        <!-- HEADER SECTION: EXPLORE APPS (Matching Mobile Screen)    -->
        <!-- ======================================================== -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-[#EC4899] animate-pulse shadow-pink-glow"></span>
                    <span class="text-xs font-black uppercase tracking-wider text-[#EC4899]">App Catalog</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                    Explore Apps
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">
                    Discover popular services & track your subscriptions
                </p>
            </div>

            <!-- Total Catalog Count Pill & Annual Switch -->
            <div class="flex items-center gap-4">
                <div class="px-4 py-2 rounded-2xl bg-white dark:bg-[#141525] border border-slate-200 dark:border-[#272A45] flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 shadow-xs">
                    <svg class="w-4 h-4 text-[#EC4899]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    <span>18 Popular Services</span>
                </div>

                <!-- Monthly / Annually Global Switch (User Requested!) -->
                <div class="flex items-center bg-white dark:bg-[#141525] p-1 rounded-2xl border border-slate-200 dark:border-[#272A45] shadow-xs">
                    <button type="button"
                            @click="billingCycle = 'monthly'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all"
                            :class="billingCycle === 'monthly' ? 'bg-[#EC4899] text-white shadow-pink-glow' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
                        Monthly
                    </button>
                    <button type="button"
                            @click="billingCycle = 'annually'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1"
                            :class="billingCycle === 'annually' ? 'bg-[#EC4899] text-white shadow-pink-glow' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
                        <span>Annually</span>
                        <span class="text-[9px] px-1.5 py-0.2 rounded-md bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30">Save 16%</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- SEARCH & FILTER BAR                                     -->
        <!-- ======================================================== -->
        <div class="bg-white dark:bg-[#141525] rounded-3xl p-4 sm:p-5 border border-slate-200 dark:border-[#272A45] shadow-xl mb-8 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Search Input -->
                <div class="relative w-full lg:max-w-md">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="Search Netflix, ChatGPT, Spotify, Canva..."
                           class="w-full text-xs font-medium rounded-2xl border-slate-200 dark:border-[#2B2E4E] bg-slate-50 dark:bg-[#181A2E] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-[#1E2038] focus:border-[#EC4899] focus:ring-2 focus:ring-pink-500/20 pl-10 pr-8 py-2.5 transition" />
                    <button type="button"
                            x-show="searchQuery.length > 0"
                            @click="searchQuery = ''"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 dark:text-slate-500 dark:hover:text-white">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Quick Filters (Row 1 from Mobile: All Services, Free Trials, Budget Plans) -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs">
                    <button type="button"
                            @click="quickFilter = 'all'"
                            class="px-4 py-2 rounded-2xl font-bold whitespace-nowrap transition-all border text-xs"
                            :class="quickFilter === 'all' ? 'bg-pink-50 dark:bg-[#1E2036] border-[#EC4899] text-[#EC4899] dark:text-white shadow-xs' : 'bg-slate-100 dark:bg-[#181A2E] border-slate-200 dark:border-[#2A2D4A] text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
                        All Services
                    </button>
                    <button type="button"
                            @click="quickFilter = 'trial'"
                            class="px-4 py-2 rounded-2xl font-bold whitespace-nowrap transition-all border text-xs flex items-center gap-1.5"
                            :class="quickFilter === 'trial' ? 'bg-pink-50 dark:bg-[#1E2036] border-[#EC4899] text-[#EC4899] dark:text-white shadow-xs' : 'bg-slate-100 dark:bg-[#181A2E] border-slate-200 dark:border-[#2A2D4A] text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
                        <span>🎁</span>
                        <span>Free Trials</span>
                    </button>
                    <button type="button"
                            @click="quickFilter = 'budget'"
                            class="px-4 py-2 rounded-2xl font-bold whitespace-nowrap transition-all border text-xs flex items-center gap-1.5"
                            :class="quickFilter === 'budget' ? 'bg-pink-50 dark:bg-[#1E2036] border-[#EC4899] text-[#EC4899] dark:text-white shadow-xs' : 'bg-slate-100 dark:bg-[#181A2E] border-slate-200 dark:border-[#2A2D4A] text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
                        <span>⚡</span>
                        <span>Budget Plans</span>
                    </button>
                </div>
            </div>

            <!-- Category Pills (Row 2 from Mobile: All, Entertainment, AI & Tech, Productivity, Music, Cloud, Design) -->
            <div class="flex items-center gap-2 overflow-x-auto pt-2 border-t border-slate-200 dark:border-[#23253F] text-xs">
                <template x-for="cat in ['All', 'Entertainment', 'AI & Tech', 'Productivity', 'Music', 'Cloud', 'Design']" :key="cat">
                    <button type="button"
                            @click="selectedCategory = cat"
                            class="px-3.5 py-1.5 rounded-full font-bold whitespace-nowrap transition-all border text-xs"
                            :class="selectedCategory === cat ? 'bg-[#EC4899] border-[#EC4899] text-white shadow-pink-glow' : 'bg-slate-100 dark:bg-[#181A2E] border-slate-200 dark:border-[#2A2D4A] text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-[#20233B] hover:text-slate-900 dark:hover:text-slate-200'"
                            x-text="cat">
                    </button>
                </template>
            </div>
        </div>


        <!-- ======================================================== -->
        <!-- POPULAR SERVICES SECTION (List / Grid Matching Mobile)  -->
        <!-- ======================================================== -->
        <div>
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">Popular Services</h2>
                    <span class="text-xs font-bold text-slate-600 dark:text-slate-400 px-2.5 py-0.5 rounded-full bg-white dark:bg-[#181A2E] border border-slate-200 dark:border-[#272A45]"
                          x-text="filteredApps.length + ' results'"></span>
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                    Prices shown in <strong class="text-slate-900 dark:text-white" x-text="$store.recurly.currency"></strong> • <span class="capitalize" x-text="billingCycle"></span>
                </div>
            </div>

            <!-- Cards Grid (Mobile list, Desktop 2 or 3 columns) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="app in filteredApps" :key="app.id">
                    <div class="rounded-[28px] p-6 border border-slate-200 dark:border-[#272A45] bg-white dark:bg-[#141525] shadow-xl hover:border-pink-500/40 transition-all duration-200 flex flex-col justify-between group">
                        
                        <div>
                            <!-- Header: Icon, Name, Category, Rating & Tag -->
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-xl shadow-md border"
                                         :class="app.iconBg">
                                        <span x-text="app.name.charAt(0)"></span>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight group-hover:text-pink-600 dark:group-hover:text-pink-300 transition" x-text="app.name"></h3>
                                        <div class="flex items-center gap-1.5 mt-0.5 text-[11px] font-bold text-slate-500 dark:text-slate-400">
                                            <span x-text="app.category"></span>
                                            <span class="text-slate-300 dark:text-slate-600">•</span>
                                            <span class="text-amber-500 dark:text-amber-400 flex items-center gap-0.5">
                                                ★ <span x-text="app.rating"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <template x-if="app.popularTag">
                                    <span class="px-2 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-pink-500/10 text-[#EC4899] border border-pink-500/20"
                                          x-text="app.popularTag"></span>
                                </template>
                            </div>

                            <!-- Description -->
                            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed font-medium mb-4 line-clamp-2" x-text="app.description"></p>

                            <!-- Badges bar: Trial Badge & Plans available & Details link -->
                            <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-4 bg-slate-50 dark:bg-[#181A2E] p-2.5 rounded-xl border border-slate-200 dark:border-[#272A45]">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md font-bold"
                                          :class="app.hasFreeTrial ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20'"
                                          x-text="app.trialBadge"></span>
                                    <span x-text="app.tiers.length + ' plans available'"></span>
                                </div>

                                <button type="button"
                                        @click="openAppModal(app)"
                                        class="text-xs font-bold text-[#EC4899] hover:text-pink-600 dark:hover:text-pink-300 transition flex items-center gap-0.5">
                                    <span>Details</span>
                                    <span>›</span>
                                </button>
                            </div>
                        </div>

                        <!-- Bottom Action Bar: Price & Add Plan Button -->
                        <div class="pt-4 border-t border-slate-200 dark:border-[#23253F] flex items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Starts at</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-base font-black text-slate-900 dark:text-white" x-text="formatPrice(app)"></span>
                                    <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400" x-text="'/' + (billingCycle === 'monthly' ? 'mo' : 'yr')"></span>
                                </div>
                            </div>

                            <!-- Button: 'Add Plan' OR '✓ In Plans' if user already subscribed -->
                            <template x-if="$store.recurly.isSubscribed(app.name)">
                                <button type="button"
                                        @click="openAppModal(app)"
                                        class="py-2.5 px-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 text-xs font-black flex items-center gap-1.5 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>In Plans</span>
                                </button>
                            </template>

                            <template x-if="!$store.recurly.isSubscribed(app.name)">
                                <button type="button"
                                        @click="quickAddFromCard(app)"
                                        class="py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 text-white text-xs font-black flex items-center justify-center gap-1.5 transition shadow-lg shadow-pink-500/25">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <span>Add Plan</span>
                                </button>
                            </template>
                        </div>

                    </div>
                </template>
            </div>

            <!-- Empty Search State -->
            <div x-show="filteredApps.length === 0" class="text-center py-16 bg-white dark:bg-[#141525] rounded-3xl border border-slate-200 dark:border-[#272A45] p-8 shadow-xl mt-6">
                <div class="w-16 h-16 rounded-2xl bg-pink-500/10 text-[#EC4899] mx-auto flex items-center justify-center mb-4 border border-pink-500/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-black text-slate-900 dark:text-white mb-1">No services match your filters</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium max-w-sm mx-auto mb-5">
                    Try searching for another service name or switch category to 'All'.
                </p>
                <button type="button"
                        @click="searchQuery = ''; selectedCategory = 'All'; quickFilter = 'all'"
                        class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-[#1E2036] text-xs font-bold text-slate-800 dark:text-white border border-slate-200 dark:border-[#2B2E4E] hover:bg-slate-200 dark:hover:bg-[#252844] transition">
                    Reset All Filters
                </button>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- APP PLAN SELECTION MODAL                                 -->
        <!-- (EXACT MATCH TO SPOTIFY & CLAUDE PRO SCREENSHOTS!)       -->
        <!-- ======================================================== -->
        <div x-cloak
             x-show="selectedApp !== null"
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title" role="dialog" aria-modal="true">
            
            <!-- Backdrop -->
            <div x-show="selectedApp !== null"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeAppModal()"
                 class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"></div>

            <div class="flex min-h-screen items-center justify-center p-3 sm:p-4 text-center">
                <div x-show="selectedApp !== null"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
                     class="relative transform rounded-3xl bg-white dark:bg-[#141525] text-left shadow-2xl transition-all my-4 w-full sm:max-w-xl border border-slate-200 dark:border-[#272A45] max-h-[85vh] flex flex-col text-slate-900 dark:text-white overflow-hidden">
                    
                    <template x-if="selectedApp">
                        <div class="flex flex-col h-full max-h-[85vh] min-h-0">
                            
                            <!-- Header with Brand Icon, Title, Rating, and Close Button (PINNED TOP) -->
                            <div class="p-5 sm:p-6 border-b border-slate-200 dark:border-[#242742] bg-slate-50 dark:bg-[#10111F] flex items-start justify-between gap-4 shrink-0">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-13 h-13 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center font-black text-2xl shadow-lg border shrink-0"
                                         :class="selectedApp.iconBg">
                                        <span x-text="selectedApp.name.charAt(0)"></span>
                                    </div>
                                    <div>
                                        <h3 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight" x-text="selectedApp.name"></h3>
                                        <div class="flex items-center gap-2 mt-0.5 text-xs font-semibold text-slate-600 dark:text-slate-300">
                                            <span class="font-bold text-[#EC4899]" x-text="selectedApp.category"></span>
                                            <span class="text-slate-300 dark:text-slate-600">•</span>
                                            <span class="text-amber-500 dark:text-amber-400 flex items-center gap-1 font-bold">
                                                ★ <span x-text="selectedApp.rating"></span>
                                                <span class="text-slate-500 dark:text-slate-400 font-medium" x-text="'(' + selectedApp.reviewCount + ')'"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <button type="button"
                                        @click="closeAppModal()"
                                        class="w-9 h-9 rounded-full bg-white dark:bg-[#181A2E] border border-slate-200 dark:border-[#2B2E4E] flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-[#20233B] transition shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Modal Body (SCROLLABLE with min-h-0 & overflow-y-auto) -->
                            <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1 min-h-0">
                                <!-- App Description -->
                                <p class="text-xs text-slate-600 dark:text-slate-300 font-medium leading-relaxed" x-text="selectedApp.description"></p>

                                <!-- Monthly / Annually Switch in Modal -->
                                <div class="p-3 rounded-2xl bg-slate-50 dark:bg-[#1A1C30] border border-slate-200 dark:border-[#272A45] flex items-center justify-between">
                                    <div class="text-xs">
                                        <span class="font-bold text-slate-900 dark:text-white block">Billing Interval</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">Switch to save on annual subscriptions</span>
                                    </div>
                                    <div class="flex items-center bg-white dark:bg-[#10111F] p-1 rounded-xl border border-slate-200 dark:border-[#23253F]">
                                        <button type="button"
                                                @click="billingCycle = 'monthly'"
                                                class="px-3 py-1 rounded-lg text-xs font-bold transition"
                                                :class="billingCycle === 'monthly' ? 'bg-[#EC4899] text-white shadow-pink-glow' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
                                            Monthly
                                        </button>
                                        <button type="button"
                                                @click="billingCycle = 'annually'"
                                                class="px-3 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1"
                                                :class="billingCycle === 'annually' ? 'bg-[#EC4899] text-white shadow-pink-glow' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'">
                                            <span>Annually</span>
                                            <span class="text-[9px] px-1 py-0.2 rounded bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 font-black">-16%</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- SELECT SUBSCRIPTION PLAN (Radio List) -->
                                <div>
                                    <label class="block text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2.5">
                                        SELECT SUBSCRIPTION PLAN
                                    </label>
                                    
                                    <div class="space-y-2.5">
                                        <template x-for="(tier, idx) in selectedApp.tiers" :key="tier.name">
                                            <div class="p-3.5 rounded-2xl border transition-all cursor-pointer flex items-center justify-between"
                                                 :class="selectedTierIndex === idx ? 'bg-pink-50 dark:bg-[#1F2038] border-[#EC4899] shadow-pink-glow' : 'bg-slate-50 dark:bg-[#181A2E] border-slate-200 dark:border-[#2A2D4A] hover:bg-slate-100 dark:hover:bg-[#1C1E34]'"
                                                 @click="selectedTierIndex = idx">
                                                
                                                <!-- Radio & Title -->
                                                <div class="flex items-center gap-3">
                                                    <div class="w-5 h-5 rounded-full border flex items-center justify-center transition shrink-0"
                                                         :class="selectedTierIndex === idx ? 'border-[#EC4899] bg-[#EC4899]' : 'border-slate-400 dark:border-slate-500 bg-transparent'">
                                                        <div class="w-2 h-2 rounded-full bg-white" x-show="selectedTierIndex === idx"></div>
                                                    </div>
                                                    <div>
                                                        <span class="text-sm font-black text-slate-900 dark:text-white" x-text="tier.name"></span>
                                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium" x-text="tier.features"></p>
                                                    </div>
                                                </div>

                                                <!-- Price -->
                                                <div class="text-right shrink-0">
                                                    <span class="text-sm font-black text-[#EC4899]"
                                                          x-text="$store.recurly.formatCurrency(getTierPrice(tier))"></span>
                                                    <span class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold block" x-text="'/' + (billingCycle === 'monthly' ? 'mo' : 'yr')"></span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- WHAT YOU GET Checklist -->
                                <div>
                                    <label class="block text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2.5">
                                        WHAT YOU GET
                                    </label>
                                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-[#181A2E] border border-slate-200 dark:border-[#272A45] space-y-2.5">
                                        <template x-for="feat in selectedApp.features" :key="feat">
                                            <div class="flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-200">
                                                <div class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>
                                                <span class="font-medium" x-text="feat"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Official Website Link -->
                                <div>
                                    <a :href="selectedApp.officialUrl"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="w-full py-2.5 px-4 rounded-xl bg-slate-50 dark:bg-[#1A1C30] hover:bg-slate-100 dark:hover:bg-[#20233B] border border-slate-200 dark:border-[#272A45] text-xs font-bold text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white flex items-center justify-center gap-2 transition">
                                        <svg class="w-3.5 h-3.5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        <span>Visit Official <span x-text="selectedApp.name"></span> Website</span>
                                    </a>
                                </div>

                            </div>

                            <!-- Bottom Action Buttons: Customize Details & Add to Subscriptions (PINNED BOTTOM) -->
                            <div class="p-4 sm:p-5 border-t border-slate-200 dark:border-[#242742] bg-slate-50 dark:bg-[#10111F] flex flex-col sm:flex-row items-center gap-3 shrink-0">
                                <button type="button"
                                        @click="customizeFromModal()"
                                        class="w-full sm:flex-1 py-3 px-4 rounded-xl border border-slate-200 dark:border-[#2B2E4E] bg-white dark:bg-[#181A2E] text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#22243C] hover:text-slate-900 dark:hover:text-white transition shadow-xs text-center">
                                    Customize Details
                                </button>

                                <button type="button"
                                        @click="addFromModal()"
                                        :disabled="isSubmitting"
                                        class="w-full sm:flex-1 py-3 px-5 rounded-xl bg-gradient-to-r from-[#EC4899] to-[#D92687] hover:opacity-95 text-white text-xs font-black transition-all shadow-lg shadow-pink-500/30 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50">
                                    <template x-if="!isSubmitting">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                            <span>Add to Subscriptions</span>
                                        </div>
                                    </template>
                                    <template x-if="isSubmitting">
                                        <div class="flex items-center gap-2">
                                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span>Adding Plan...</span>
                                        </div>
                                    </template>
                                </button>
                            </div>

                        </div>
                    </template>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>