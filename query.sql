SELECT id, code, name, file_path FROM documents WHERE code = 'ISA-EXAMPLE-2026';
SELECT id, user_id, document_id, status FROM purchases WHERE document_id IN (SELECT id FROM documents WHERE code IN ('ISO-14001-2015', 'ISA-EXAMPLE-2026')) LIMIT 5;
SELECT id, email, name FROM users LIMIT 3;
