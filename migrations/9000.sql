-- Fork-only migration (not from upstream grocy) - intentionally numbered far above the
-- sequential range to avoid colliding with upstream's own future numbered migrations.
-- See .agent/notes/local-dev-setup.md for the numbering convention.

ALTER TABLE locations
ADD parent_location_id INT;

CREATE VIEW locations_resolved
AS
WITH RECURSIVE lr(location_id, ancestor_location_id, level)
AS (
	SELECT id, id, 0
	FROM locations

	UNION ALL

	SELECT lr.location_id, l.parent_location_id, lr.level + 1
	FROM lr
	JOIN locations l
		ON l.id = lr.ancestor_location_id
	WHERE l.parent_location_id IS NOT NULL
	LIMIT 10000 -- Safety limit to prevent infinite loops due to a cyclic hierarchy
)
SELECT
	1 AS id, -- Dummy, LessQL needs an id column
	*
FROM lr;

CREATE TRIGGER prevent_self_nested_locations_INS BEFORE INSERT ON locations
BEGIN
	SELECT CASE WHEN((
		SELECT 1
		WHERE NEW.parent_location_id IS NOT NULL
			AND NEW.parent_location_id = NEW.id
	) NOTNULL) THEN RAISE(ABORT, 'A location cannot be its own parent') END;
END;

CREATE TRIGGER prevent_self_nested_locations_UPD BEFORE UPDATE ON locations
BEGIN
	SELECT CASE WHEN((
		SELECT 1
		WHERE NEW.parent_location_id IS NOT NULL
			AND NEW.parent_location_id = NEW.id
	) NOTNULL) THEN RAISE(ABORT, 'A location cannot be its own parent') END;

	SELECT CASE WHEN((
		SELECT 1
		FROM locations_resolved lr
		WHERE NEW.parent_location_id IS NOT NULL
			AND lr.location_id = NEW.parent_location_id
			AND lr.ancestor_location_id = NEW.id
	) NOTNULL) THEN RAISE(ABORT, 'Cyclic location hierarchy detected') END;
END;
