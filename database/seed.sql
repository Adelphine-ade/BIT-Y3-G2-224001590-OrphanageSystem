USE orphanage_system_db;

INSERT IGNORE INTO children (child_id, full_name, dob, gender, admission_date, health_notes) VALUES
(1, 'Aline Mukamana', '2015-04-12', 'Female', '2022-01-15', 'Fictional sample record'),
(2, 'Eric Ndayisenga', '2013-09-03', 'Male', '2021-06-10', 'Fictional sample record'),
(3, 'Grace Uwase', '2017-02-21', 'Female', '2023-03-05', 'Fictional sample record');

INSERT IGNORE INTO sponsors (sponsor_id, full_name, email, phone, country) VALUES
(1, 'Jean Example', 'jean@example.test', '+250700000001', 'Rwanda'),
(2, 'Mary Sample', 'mary@example.test', '+250700000002', 'Kenya');

INSERT IGNORE INTO donations (donation_id, sponsor_id, child_id, amount, donated_at, purpose) VALUES
(1, 1, 1, 50000.00, '2026-01-15', 'School materials'),
(2, 2, NULL, 75000.00, '2026-02-10', 'General support');
