<?php

namespace Database\Seeders;

use App\Models\ImageAlbum;
use App\Models\AlbumImage;
use Illuminate\Database\Seeder;

class AlbumSeeder extends Seeder
{
    public function run(): void
    {
        // ====================================================================
        // ALBUM 1: Factory Overview & Building
        // ====================================================================
        $album1 = ImageAlbum::create([
            'title' => 'Factory Overview',
            'slug' => 'factory-overview',
            'description' => 'Aerial and exterior views of TexEurop\'s 350,000 sq ft LEED Platinum certified manufacturing complex in Adamjee EPZ, Narayanganj, Bangladesh.',
            'cover_image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 1,
        ]);

        $album1Images = [
            ['path' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'title' => 'TexEurop Main Factory Complex — Adamjee EPZ'],
            ['path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop', 'title' => 'Corporate Office Building'],
            ['path' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800&auto=format&fit=crop', 'title' => 'Factory Exterior — LEED Platinum Certified'],
            ['path' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?q=80&w=800&auto=format&fit=crop', 'title' => 'Aerial View of Manufacturing Campus'],
            ['path' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=800&auto=format&fit=crop', 'title' => 'Main Entrance & Security Gate'],
            ['path' => 'https://images.unsplash.com/photo-1536924940846-8c6c10b2f38b?q=80&w=800&auto=format&fit=crop', 'title' => 'Factory Parking and Loading Bay'],
        ];
        foreach ($album1Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album1->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 2: Spinning Unit
        // ====================================================================
        $album2 = ImageAlbum::create([
            'title' => 'Spinning Unit',
            'slug' => 'spinning-unit',
            'description' => 'Our state-of-the-art spinning floor with 40,000 spindles producing combed and carded cotton yarn Ne 20s to Ne 60s using Autoconer X6 winding machines.',
            'cover_image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 2,
        ]);

        $album2Images = [
            ['path' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop', 'title' => 'Spinning Floor — 40,000 Spindles'],
            ['path' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=800&auto=format&fit=crop', 'title' => 'Autoconer X6 Winding Machines'],
            ['path' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=800&auto=format&fit=crop', 'title' => 'Yarn Quality Testing Lab'],
            ['path' => 'https://images.unsplash.com/photo-1565468918545-0ee0f1cf7f1a?q=80&w=800&auto=format&fit=crop', 'title' => 'Cotton Bale Opening Section'],
            ['path' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop', 'title' => 'Ring Spinning Frames'],
            ['path' => 'https://images.unsplash.com/photo-1590664863293-39ba67e43f34?q=80&w=800&auto=format&fit=crop', 'title' => 'Yarn Cone Packing Area'],
        ];
        foreach ($album2Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album2->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 3: Knitting Section
        // ====================================================================
        $album3 = ImageAlbum::create([
            'title' => 'Knitting Section',
            'slug' => 'knitting-section',
            'description' => 'Circular and flat knitting machines from Mayer & Cie (Germany), Terrot, and Shima Seiki (Japan) producing single jersey, pique, rib, interlock, fleece, and terry fabrics.',
            'cover_image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 3,
        ]);

        $album3Images = [
            ['path' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop', 'title' => 'Circular Knitting Machines — Mayer & Cie'],
            ['path' => 'https://images.unsplash.com/photo-1604871000636-074fa5117945?q=80&w=800&auto=format&fit=crop', 'title' => 'Knitting Floor — 65 Machines in Operation'],
            ['path' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=800&auto=format&fit=crop', 'title' => 'Fabric Rolling and Inspection'],
            ['path' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=800&auto=format&fit=crop', 'title' => 'French Terry Fabric Production'],
            ['path' => 'https://images.unsplash.com/photo-1607453998774-d533f65dac99?q=80&w=800&auto=format&fit=crop', 'title' => 'Knitted Fabric Storage — Greige Goods'],
            ['path' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop', 'title' => 'Shima Seiki Wholegarment Machines'],
        ];
        foreach ($album3Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album3->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 4: Dyeing & Finishing
        // ====================================================================
        $album4 = ImageAlbum::create([
            'title' => 'Dyeing & Finishing',
            'slug' => 'dyeing-finishing',
            'description' => 'Advanced dyeing unit with 25 high-temperature jet dyeing machines, computerized colour matching lab, and zero liquid discharge ETP treating 100% of wastewater.',
            'cover_image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 4,
        ]);

        $album4Images = [
            ['path' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'title' => 'High-Temperature Jet Dyeing Machines'],
            ['path' => 'https://images.unsplash.com/photo-1610337673044-720471f83677?q=80&w=800&auto=format&fit=crop', 'title' => 'Colour Lab — Spectrophotometer Matching'],
            ['path' => 'https://images.unsplash.com/photo-1540555700478-4be289fbec6d?q=80&w=800&auto=format&fit=crop', 'title' => 'Fabric Dyeing Process — Reactive Dyes'],
            ['path' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800&auto=format&fit=crop', 'title' => 'Effluent Treatment Plant — Zero Liquid Discharge'],
            ['path' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=800&auto=format&fit=crop', 'title' => 'Rooftop Solar Panels — 2.2MW Capacity'],
            ['path' => 'https://images.unsplash.com/photo-1590664863293-39ba67e43f34?q=80&w=800&auto=format&fit=crop', 'title' => 'Fabric Stenter and Compacting Machine'],
        ];
        foreach ($album4Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album4->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 5: Cutting & Sewing
        // ====================================================================
        $album5 = ImageAlbum::create([
            'title' => 'Cutting & Sewing',
            'slug' => 'cutting-sewing',
            'description' => '16 automated production lines with 500+ industrial sewing machines, Gerber automated cutting systems, and 2,000 skilled operators producing 40 million garments annually.',
            'cover_image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 5,
        ]);

        $album5Images = [
            ['path' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop', 'title' => 'Sewing Floor — 16 Production Lines'],
            ['path' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=800&auto=format&fit=crop', 'title' => 'Gerber Automated Fabric Cutting System'],
            ['path' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop', 'title' => 'Industrial Sewing Machines in Operation'],
            ['path' => 'https://images.unsplash.com/photo-1485217988980-729de1c11c3e?q=80&w=800&auto=format&fit=crop', 'title' => 'Skilled Workers at Sewing Stations'],
            ['path' => 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=800&auto=format&fit=crop', 'title' => 'Finishing and Trimming Section'],
            ['path' => 'https://images.unsplash.com/photo-1571805618142-0b2b0a2b7c30?q=80&w=800&auto=format&fit=crop', 'title' => 'Ironing and Pressing Station'],
            ['path' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop', 'title' => 'Fabric Layering and Spreading'],
            ['path' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop', 'title' => 'Final Assembly and Packing Line'],
        ];
        foreach ($album5Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album5->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 6: Quality Control
        // ====================================================================
        $album6 = ImageAlbum::create([
            'title' => 'Quality Control',
            'slug' => 'quality-control',
            'description' => 'Our ISO 17025 accredited in-house laboratory conducts 50+ physical, chemical, and colour fastness tests. 100% inline inspection with AQL 2.5 standard.',
            'cover_image' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 6,
        ]);

        $album6Images = [
            ['path' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop', 'title' => 'Final Quality Inspection — AQL 2.5'],
            ['path' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?q=80&w=800&auto=format&fit=crop', 'title' => 'In-House Testing Laboratory'],
            ['path' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=800&auto=format&fit=crop', 'title' => 'Colour Fastness and Shrinkage Testing'],
            ['path' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=800&auto=format&fit=crop', 'title' => 'Fabric Tensile Strength Testing'],
            ['path' => 'https://images.unsplash.com/photo-1565468918545-0ee0f1cf7f1a?q=80&w=800&auto=format&fit=crop', 'title' => 'Chemical and AZO Dye Testing'],
            ['path' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=800&auto=format&fit=crop', 'title' => 'Inline Quality Check on Production Line'],
        ];
        foreach ($album6Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album6->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 7: Sustainability & Environment
        // ====================================================================
        $album7 = ImageAlbum::create([
            'title' => 'Sustainability & Environment',
            'slug' => 'sustainability-environment',
            'description' => 'Green initiatives at TexEurop including 2.2MW rooftop solar, zero liquid discharge ETP, rainwater harvesting, and green landscaping across our LEED Platinum campus.',
            'cover_image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 7,
        ]);

        $album7Images = [
            ['path' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop', 'title' => 'Rooftop Solar Panels — Clean Energy Generation'],
            ['path' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=800&auto=format&fit=crop', 'title' => 'Solar Array — 2.2MW Peak Capacity'],
            ['path' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800&auto=format&fit=crop', 'title' => 'Rainwater Harvesting Tanks'],
            ['path' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?q=80&w=800&auto=format&fit=crop', 'title' => 'Green Landscaping Around Factory'],
            ['path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop', 'title' => 'Energy-Efficient Factory Building'],
            ['path' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800&auto=format&fit=crop', 'title' => 'LEED Platinum Certified Building'],
        ];
        foreach ($album7Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album7->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 8: Product Showcase
        // ====================================================================
        $album8 = ImageAlbum::create([
            'title' => 'Product Showcase',
            'slug' => 'product-showcase',
            'description' => 'Our complete product range including formal shirts, activewear, denim jeans, knitwear polo shirts, workwear, kids wear, and nightwear — all made in Bangladesh.',
            'cover_image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 8,
        ]);

        $album8Images = [
            ['path' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=800&auto=format&fit=crop', 'title' => 'Classic Oxford Dress Shirts — Formal Wear'],
            ['path' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?q=80&w=800&auto=format&fit=crop', 'title' => 'Premium Poplin Business Shirts'],
            ['path' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=800&auto=format&fit=crop', 'title' => 'Slim Fit Stretch Denim Jeans'],
            ['path' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=800&auto=format&fit=crop', 'title' => 'Performance Dry-Fit Active T-Shirts'],
            ['path' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800&auto=format&fit=crop', 'title' => 'GOTS Organic Cotton Polo Shirts'],
            ['path' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?q=80&w=800&auto=format&fit=crop', 'title' => 'Heavyweight Fleece Hoodies'],
            ['path' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?q=80&w=800&auto=format&fit=crop', 'title' => 'Industrial Safety Coveralls'],
            ['path' => 'https://images.unsplash.com/photo-1503919545889-aef636e74ad4?q=80&w=800&auto=format&fit=crop', 'title' => 'Kids Printed Cotton T-Shirt Sets'],
        ];
        foreach ($album8Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album8->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 9: Worker Safety & Welfare
        // ====================================================================
        $album9 = ImageAlbum::create([
            'title' => 'Worker Safety & Welfare',
            'slug' => 'worker-safety-welfare',
            'description' => 'TexEurop\'s commitment to worker safety, health, and well-being — WRAP Platinum certified with fire safety systems, medical centre, and worker amenity facilities.',
            'cover_image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 9,
        ]);

        $album9Images = [
            ['path' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=800&auto=format&fit=crop', 'title' => 'Fire Safety Equipment and Sprinkler System'],
            ['path' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=800&auto=format&fit=crop', 'title' => 'In-Factory Medical Centre'],
            ['path' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=800&auto=format&fit=crop', 'title' => 'Worker Training and Education Centre'],
            ['path' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=800&auto=format&fit=crop', 'title' => 'Skills Development Training Session'],
            ['path' => 'https://images.unsplash.com/photo-1593113646441-04a652fb44a9?q=80&w=800&auto=format&fit=crop', 'title' => 'Worker Canteen and Break Area'],
            ['path' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800&auto=format&fit=crop', 'title' => 'Female Workers at Sewing Station'],
        ];
        foreach ($album9Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album9->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }

        // ====================================================================
        // ALBUM 10: Exports & Logistics
        // ====================================================================
        $album10 = ImageAlbum::create([
            'title' => 'Exports & Logistics',
            'slug' => 'exports-logistics',
            'description' => 'Shipping and logistics operations — container loading at factory, trucking to Chittagong Sea Port, and export documentation for global buyers across 30+ countries.',
            'cover_image' => 'https://images.unsplash.com/photo-1566576912327-1098532d7898?q=80&w=800&auto=format&fit=crop',
            'status' => 'active',
            'sort_order' => 10,
        ]);

        $album10Images = [
            ['path' => 'https://images.unsplash.com/photo-1566576912327-1098532d7898?q=80&w=800&auto=format&fit=crop', 'title' => 'Container Loading at Factory Dock'],
            ['path' => 'https://images.unsplash.com/photo-1494412574643-ff11b0a5c1c3?q=80&w=800&auto=format&fit=crop', 'title' => 'Finished Goods Warehousing'],
            ['path' => 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?q=80&w=800&auto=format&fit=crop', 'title' => 'Export Packing and Labelling Station'],
            ['path' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=800&auto=format&fit=crop', 'title' => 'Chittagong Sea Port — Container Yard'],
            ['path' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=800&auto=format&fit=crop', 'title' => 'Export Documentation and Compliance'],
            ['path' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?q=80&w=800&auto=format&fit=crop', 'title' => 'Truck Loading for Chittagong Port'],
        ];
        foreach ($album10Images as $i => $img) {
            AlbumImage::create([
                'album_id' => $album10->id,
                'image_path' => $img['path'],
                'title' => $img['title'],
                'alt_text' => $img['title'],
                'sort_order' => $i + 1,
            ]);
        }
    }
}
