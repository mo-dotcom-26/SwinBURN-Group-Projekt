-- ==========================================================================
-- Table: featured_bundles
-- Author: Moritz - 106694564
-- Purpose: Stores featured product bundles displayed in the index.php carousel
-- ==========================================================================

CREATE TABLE IF NOT EXISTS featured_bundles (
    bundle_id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    bundle_name VARCHAR(120) NOT NULL,
    items_included VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    display_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO featured_bundles (category, bundle_name, items_included, price, display_order) VALUES
('Study Essentials', 'Starter Pack', 'Sleek Notebook, Pen Set', 15.00, 1),
('Study Essentials', 'Focus Kit', 'Study Earbuds, Notebook', 45.00, 2),
('Tech Gear', 'Library Pro Bundle', 'Noise-Cancelling Earbuds, Portable Charger', 85.00, 3),
('Creative Workflow', 'Beginner Artist', '100pg Sketch Book, Customizable Pencil Set', 20.00, 4),
('Creative Workflow', 'Aspiring Painter', 'Easel, Quality Oil Paints, 3 Brush Combo', 89.00, 5),
('Creative Workflow', 'Crafty Kit', 'Hot Glue Gun (glue included), Modeling Figurine, Box Cutter + Attachments', 55.00, 6),
('Exam Prep', 'All-Nighter Cram Pack', 'Highlighters, Index Cards, Desk Lamp, Reusable Coffee Tumbler, Earplugs', 38.00, 7),
('Coding & Lab', 'STEM Bench Kit', 'Breadboard, Jumper Wires, Digital Multimeter', 64.00, 8),
('Desk Ergonomics', 'Posture & Grip Set', 'Wrist Rest, Ergonomic Stylus, Laptop Stand, Cable Clips', 72.00, 9);
