-- ---------------------------------------------------------------------------
-- Employee Directory - sample data
-- Run after sql/schema.sql.
-- ---------------------------------------------------------------------------

USE employee_crud;

INSERT INTO employees (name, address, salary) VALUES
    ('Alicia Joseph', 'St. George''s, Grenada', 54000),
    ('Marcus Thomas', 'Grand Anse, St. George''s, Grenada', 47500),
    ('Shania Charles', 'Gouyave, St. John''s, Grenada', 51000),
    ('Devin Mitchell', 'Grenville, St. Andrew''s, Grenada', 46000),
    ('Renee Baptiste', 'Victoria, St. Mark''s, Grenada', 58500);
