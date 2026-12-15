

INSERT INTO level (level_id, level_name) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

INSERT INTO course (course_id, title, description, image_url, image_alt, course_link, length_weeks, level_id) VALUES
(1, 'Web Development', 'Learn HTML, CSS and responsive design.',
 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQc4lLGNoUHfPuzxjYs-fGHqAU4hPC3ilqQK-xYkp6TEA&s=10',
 'Laptop showing website code', 'https://developer.mozilla.org/', 6, 1),
(2, 'Databases', 'Design tables and write SQL queries.',
 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSTEEmwgGMamCLNv3DSFd12m5osedAdbotsdHo9_2WZgw_po-NLFm4s9SXv&s=10',
 'Database servers in a data center', 'https://www.w3schools.com/sql/', 5, 2),
(3, 'Algorithms', 'Practise searching, sorting and problem solving.',
 'https://cms.boardmix.com/images/articles/create-algorithm-flowchart-in-boardmix-step-2.png',
 'Flowchart on a whiteboard showing an algorithm', 'https://www.freecodecamp.org/', 7, 2),
(4, 'Networking', 'Understand IP addresses, DNS and how data travels.',
 'https://static.vecteezy.com/system/resources/thumbnails/073/975/330/small/network-switch-component-with-connected-fiber-ports-illuminated-in-blue-light-png.png',
 'Network cables connected to a switch', 'https://developer.mozilla.org/', 4, 1);

INSERT INTO module (course_id, module_number, module_title) VALUES
(1, 1, 'HTML Basics'),
(1, 2, 'CSS Styling'),
(1, 3, 'Flexbox and Grid'),
(1, 4, 'Responsive Design'),
(1, 5, 'JavaScript Basics'),
(1, 6, 'Final Project'),
(2, 1, 'Introduction to Databases'),
(2, 2, 'Designing Tables'),
(2, 3, 'Writing SQL Queries'),
(2, 4, 'Joins and Views'),
(2, 5, 'Normalization'),
(3, 1, 'Introduction to Algorithms'),
(3, 2, 'Searching'),
(3, 3, 'Sorting'),
(3, 4, 'Recursion'),
(3, 5, 'Data Structures'),
(3, 6, 'Problem Solving'),
(3, 7, 'Complexity'),
(4, 1, 'Network Basics'),
(4, 2, 'IP Addressing'),
(4, 3, 'DNS'),
(4, 4, 'How Data Travels');

INSERT INTO resource_type (type_id, type_name) VALUES
(1, 'Documentation'),
(2, 'Tool'),
(3, 'Game'),
(4, 'Video'),
(5, 'Tutorial');


INSERT INTO resource (resource_id, title, url, description, course_id, type_id) VALUES
(1, 'MDN Web Docs',       'https://developer.mozilla.org/',   'HTML, CSS and JavaScript reference', 1, 1),
(2, 'W3C Validator',      'https://validator.w3.org/',        'Check your HTML for errors', 1, 2),
(3, 'Flexbox Froggy',     'https://flexboxfroggy.com/',       'Learn Flexbox with a game', 1, 3),
(4, 'Grid Garden',        'https://cssgridgarden.com/',       'Learn CSS Grid with a game', 1, 3),
(5, 'W3Schools SQL',      'https://www.w3schools.com/sql/',   'SQL tutorial with examples', 2, 5),
(6, 'freeCodeCamp',       'https://www.freecodecamp.org/',    'Free coding and algorithm practice', 3, 5),
(7, 'Khan Academy',       'https://www.khanacademy.org/',     'General learning resource for any subject', NULL, 5);

INSERT INTO announcement (announcement_id, title, message, posted_date) VALUES
(1, 'Workshop submissions', 'Upload your workshop to the student server before the next session.', '2026-12-08'),
(2, 'Quiz reminder', 'The HTML and CSS basics quiz will be held next week.', '2026-12-10'),
(3, 'New material', 'Networking course notes have been added.', '2026-12-12');

INSERT INTO deadline (deadline_id, title, due_date, course_id) VALUES
(1, 'Workshop 1: Responsive website', '2026-12-20', 1),
(2, 'Quiz: HTML and CSS basics', '2026-12-22', 1);
