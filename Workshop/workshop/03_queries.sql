
SELECT r.title AS resource_title, c.title AS course_title, rt.type_name
FROM resource r
INNER JOIN course c ON r.course_id = c.course_id
INNER JOIN resource_type rt ON r.type_id = rt.type_id;



SELECT c.title AS course_title, r.title AS resource_title
FROM course c
LEFT JOIN resource r ON c.course_id = r.course_id;



SELECT r.title AS resource_title, c.title AS course_title
FROM resource r
LEFT JOIN course c ON r.course_id = c.course_id;



CREATE VIEW course_resources AS
SELECT c.title AS course_title, l.level_name, r.title AS resource_title, rt.type_name, r.url
FROM course c
INNER JOIN level l ON c.level_id = l.level_id
INNER JOIN resource r ON c.course_id = r.course_id
INNER JOIN resource_type rt ON r.type_id = rt.type_id;


SELECT * FROM course_resources;



SELECT c.title AS course_title, COUNT(r.resource_id) AS resource_count
FROM course c
LEFT JOIN resource r ON c.course_id = r.course_id
GROUP BY c.course_id, c.title;



WITH ResourceCounts AS (
  SELECT course_id, COUNT(*) AS resource_count
  FROM resource
  WHERE course_id IS NOT NULL
  GROUP BY course_id
)
SELECT c.title AS course_title, COALESCE(rc.resource_count, 0) AS resource_count
FROM course c
LEFT JOIN ResourceCounts rc ON c.course_id = rc.course_id
ORDER BY resource_count DESC, course_title;

