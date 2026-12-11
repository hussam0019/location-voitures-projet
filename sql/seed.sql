USE location_voitures;

INSERT INTO users (id, name, email, password, phone, driving_license_number, role, is_active)
VALUES
(1, 'Administrateur Demo', 'admin@location.test', '$2y$12$z3v7gQr0te3vh0eop9dB0OeE9Z3I6Yzebc2kWIbR07zXLmQSJHk4.', '0600000001', NULL, 'admin', TRUE),
(2, 'Sara Benali', 'sara.benali@example.test', '$2y$12$z3v7gQr0te3vh0eop9dB0OeE9Z3I6Yzebc2kWIbR07zXLmQSJHk4.', '0600000002', 'MA-TEST-1001', 'client', TRUE),
(3, 'Youssef Amrani', 'youssef.amrani@example.test', '$2y$12$z3v7gQr0te3vh0eop9dB0OeE9Z3I6Yzebc2kWIbR07zXLmQSJHk4.', '0600000003', 'MA-TEST-1002', 'client', TRUE);


INSERT INTO agencies (id, owner_id, name, address, city, phone, email)
VALUES
(1, 1, 'Agence Centre', 'Avenue Mohammed V', 'Marrakech', '0524000001', 'centre@location.test');


INSERT INTO categories (id, name, slug, description)
VALUES
(1, 'SUV', 'suv', 'Vehicules de type SUV.'),
(2, 'Berline', 'berline', 'Vehicules de type berline.'),
(3, 'Economique', 'economique', 'Vehicules economiques pour les petits budgets.'),
(4, 'Luxe', 'luxe', 'Vehicules haut de gamme.'),
(5, 'Utilitaire', 'utilitaire', 'Vehicules utilitaires.');


INSERT INTO brands (id, name, logo)
VALUES
(1, 'Renault', NULL),
(2, 'Dacia', NULL),
(3, 'Peugeot', NULL),
(4, 'Mercedes-Benz', NULL);


INSERT INTO vehicles
(id, category_id, brand_id, agency_id, model, registration_plate, `year`, color, daily_price, fuel_type, transmission, seats_count, mileage, status, description, image_url)
VALUES
(1, 3, 1, 1, 'Clio V', 'TEST-1001', 2023, 'Blanc', 250.00, 'petrol', 'manual', 5, 18000, 'available', 'Citadine economique pour les trajets quotidiens.', NULL),
(2, 1, 2, 1, 'Duster', 'TEST-1002', 2022, 'Gris', 400.00, 'diesel', 'manual', 5, 32000, 'available', 'SUV adapte aux trajets en ville et sur route.', NULL),
(3, 2, 3, 1, '508', 'TEST-1003', 2024, 'Noir', 550.00, 'diesel', 'automatic', 5, 12000, 'available', 'Berline confortable.', NULL),
(4, 4, 4, 1, 'Classe C', 'TEST-1004', 2024, 'Noir', 1200.00, 'hybrid', 'automatic', 5, 8000, 'available', 'Vehicule de categorie luxe.', NULL);


INSERT INTO options (id, name, description, daily_price)
VALUES
(1, 'GPS', 'Systeme de navigation.', 50.00),
(2, 'Siege bebe', 'Siege pour enfant.', 40.00),
(3, 'Conducteur additionnel', 'Ajout d un conducteur autorise.', 60.00),
(4, 'Assurance', 'Option d assurance complementaire.', 100.00);


INSERT INTO maintenances
(id, vehicle_id, type, description, cost, start_date, end_date, mileage_at_service, status)
VALUES
(1, 1, 'Vidange', 'Entretien periodique du vehicule.', 700.00, '2026-10-10', '2026-10-10', 17500, 'completed'),
(2, 2, 'Pneus', 'Verification et remplacement des pneus.', 1800.00, '2026-11-15', '2026-11-15', 31500, 'completed'),
(3, 3, 'Controle technique', 'Controle technique periodique.', 500.00, '2026-12-20', NULL, 12000, 'scheduled');



INSERT INTO rentals
(id, user_id, vehicle_id, reference, start_date, end_date, actual_return_date, pickup_mileage, return_mileage, total_price, deposit_amount, status)
VALUES
(1, 2, 1, 'LOC-2026-0001', '2026-11-01 09:00:00', '2026-11-04 09:00:00', '2026-11-04 08:45:00', 17500, 17820, 750.00, 500.00, 'completed'),
(2, 3, 2, 'LOC-2026-0002', '2026-12-10 10:00:00', '2026-12-12 10:00:00', NULL, NULL, NULL, 800.00, 500.00, 'confirmed');


INSERT INTO rental_option (rental_id, option_id, quantity, unit_price)
VALUES
(1, 1, 1, 50.00),
(1, 2, 1, 40.00),
(2, 3, 1, 60.00),
(2, 4, 1, 100.00);


INSERT INTO payments
(id, rental_id, amount, payment_type, payment_method, payment_status, transaction_id, paid_at)
VALUES
(1, 1, 750.00, 'rental', 'card', 'paid', 'TEST-TXN-0001', '2026-11-01 08:30:00'),
(2, 1, 500.00, 'deposit', 'card', 'paid', 'TEST-TXN-0002', '2026-11-01 08:31:00'),
(3, 2, 500.00, 'deposit', 'cash', 'paid', NULL, '2026-12-01 12:00:00');


INSERT INTO reviews (id, user_id, vehicle_id, rating, comment, is_approved)
VALUES
(1, 2, 1, 5, 'Vehicule confortable et propre.', TRUE);