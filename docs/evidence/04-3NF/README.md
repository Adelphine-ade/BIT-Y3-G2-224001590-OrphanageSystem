## Database Normalization

The Orphanage Management System database is designed following the three database normalization principles.

### First Normal Form (1NF)
All tables have primary keys, and attributes are stored in separate columns. The database avoids repeating groups and stores individual attribute values in their respective fields.

### Second Normal Form (2NF)
All four tables use single-column primary keys. Every non-key attribute depends on its respective table's primary key, eliminating partial dependencies.

### Third Normal Form (3NF)
The database separates users, children, sponsors and donations into four independent entities. Non-key attributes are designed to depend directly on their respective primary keys.

For example, the donations table stores sponsor_id and child_id as foreign keys instead of duplicating sponsor and child information.

This reduces unnecessary data duplication and helps maintain referential integrity.

### Conclusion
The database schema is designed to satisfy 1NF, 2NF and 3NF requirements.