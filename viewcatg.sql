CREATE TABLE IF NOT EXISTS category_types (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT,
    icon TEXT,
    theme TEXT NOT NULL DEFAULT 'basic',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO category_types
(name, slug, description, icon, theme)
VALUES
('Electronics', 'electronics', 'Electronic devices and technology.', 'bi-cpu', 'basic'),

('Vehicles', 'vehicles', 'Cars, motorcycles and transportation.', 'bi-car-front', 'basic'),

('Fashion & Clothing', 'fashion-clothing', 'Clothing, shoes and fashion products.', 'bi-shirt', 'basic'),

('Accessories', 'accessories', 'Fashion and everyday accessories.', 'bi-handbag', 'basic'),

('Home & Living', 'home-living', 'Products for homes and everyday living.', 'bi-house', 'basic'),

('Furniture', 'furniture', 'Furniture for homes, offices and outdoor spaces.', 'bi-lamp', 'basic'),

('Sports & Outdoors', 'sports-outdoors', 'Sports equipment and outdoor activities.', 'bi-dribbble', 'basic'),

('Beauty & Personal Care', 'beauty-personal-care', 'Beauty, skincare and personal care products.', 'bi-stars', 'basic'),

('Health & Wellness', 'health-wellness', 'Health and wellness equipment.', 'bi-heart-pulse', 'basic'),

('Books & Education', 'books-education', 'Books, textbooks and educational materials.', 'bi-book', 'basic'),

('Toys & Games', 'toys-games', 'Toys, games and entertainment products.', 'bi-controller', 'basic'),

('Baby & Kids', 'baby-kids', 'Products for babies and children.', 'bi-balloon', 'basic'),

('Jewelry & Watches', 'jewelry-watches', 'Jewelry, watches and precious accessories.', 'bi-gem', 'basic'),

('Gaming', 'gaming', 'Gaming consoles, games and equipment.', 'bi-controller', 'basic'),

('Office & School', 'office-school', 'Office equipment and school supplies.', 'bi-briefcase', 'basic'),

('Tools & Hardware', 'tools-hardware', 'Tools, hardware and repair equipment.', 'bi-tools', 'basic'),

('Garden & Outdoor Living', 'garden-outdoor', 'Gardening and outdoor living products.', 'bi-flower1', 'basic'),

('Food & Beverages', 'food-beverages', 'Food, snacks and beverages.', 'bi-cup-hot', 'basic'),

('Pet Supplies', 'pet-supplies', 'Products and accessories for pets.', 'bi-heart', 'basic'),

('Art & Crafts', 'art-crafts', 'Art materials and creative supplies.', 'bi-palette', 'basic'),

('Music & Instruments', 'music-instruments', 'Musical instruments and accessories.', 'bi-music-note', 'basic'),

('Cameras & Photography', 'cameras-photography', 'Cameras and photography equipment.', 'bi-camera', 'basic'),

('Travel & Luggage', 'travel-luggage', 'Travel bags, luggage and accessories.', 'bi-suitcase', 'basic'),

('Collectibles & Memorabilia', 'collectibles-memorabilia', 'Collectibles, antiques and memorabilia.', 'bi-trophy', 'basic'),

('Industrial & Business', 'industrial-business', 'Industrial and commercial equipment.', 'bi-building', 'basic'),

('Construction & Renovation', 'construction-renovation', 'Construction and renovation materials.', 'bi-hammer', 'basic'),

('Real Estate', 'real-estate', 'Residential and commercial properties.', 'bi-buildings', 'basic'),

('Musical Media & Entertainment', 'media-entertainment', 'Movies, records and entertainment media.', 'bi-film', 'basic'),

('Events & Seasonal', 'events-seasonal', 'Seasonal products and celebration supplies.', 'bi-calendar-event', 'basic'),

('Other', 'other', 'Miscellaneous products and categories.', 'bi-grid', 'basic');