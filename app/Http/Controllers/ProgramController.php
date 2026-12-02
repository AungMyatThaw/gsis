<?php

namespace App\Http\Controllers;

class ProgramController extends Controller
{
    public function overview(string $program)
    {
        return $this->render($program, 'overview');
    }

    public function curriculum(string $program)
    {
        return $this->render($program, 'curriculum');
    }

    public function principalMessage(string $program)
    {
        return $this->render($program, 'principal-message');
    }

    private function render(string $slug, string $page)
    {
        $data = $this->getProgram($slug);

        $titles = [
            'overview' => $data['name'] . ' Overview',
            'curriculum' => $data['name'] . ' Curriculum',
            'principal-message' => $data['name'] . ' Principal Message'
        ];

        return view('pages.programs.show', [
            'slug'     => $slug,
            'name'     => $data['name'],
            'page'     => $page,
            'title'    => $titles[$page] ?? $data['name'],
            'sections' => $data[$page],
        ]);
    }

    // Temporary hard-coded data. Later: replace with a model query.
    // Receptions , primary & secondary in order
    private function getProgram(string $slug): array
    {
        $programs = [

            'receptions' => [
                'name' => 'Receptions',
                'overview' => [
                    // [
                    //     'title' =>  'Pearson Edexcel iPrimary Early Years Curriculum',
                    // ],
                    'children' => [
                        'title' => 'A Strong Foundation for Lifelong Learning',
                        'paragraphs' => [
                            'At Global Stars International School (GSIS), we believe that every child deserves an engaging and meaningful educational experience that builds knowledge, confidence, curiosity and a love of learning.',
                            "Our Early Years programme follows Pearson's curriculum framework and structured lesson-planning approach, providing children with carefully planned learning experiences across English, Mathematics and World Around Us.",
                            'Through guided instruction, practical activities, exploration, discussion and purposeful play, children develop essential knowledge and skills while building a strong foundation for their future education.',
                        ],
                    ],
                ],

                'curriculum' => [
                    [
                        'title' => '1. Our Pearson Curriculum',
                        'paragraphs' => [
                            'Our Early Years curriculum is organised around three key learning areas.',
                        ],
                        'children' => [
                            [
                                'title' => '1. English',
                                'paragraphs' => [
                                    'Building strong foundations in language, communication, early reading and writing.',
                                    'Children develop their English skills through:',

                                    ['list' => [
                                        'Listening and speaking activities',
                                        'Vocabulary development',
                                        'Letter recognition and phonics',
                                        'Letter names and sounds',
                                        'Early reading and book handling',
                                        'Handwriting and letter formation',
                                    ]],
                                ]
                            ],

                            [
                                'title' => '2. Mathematics',
                                'paragraphs' => [
                                    'Developing early mathematical understanding through practical experiences and problem-solving.',
                                    'Children explore:',
                                    ['list' => [
                                        'Counting and number recognition',
                                        'Comparing quantities',
                                        'More and fewer',
                                        'Sorting and grouping',
                                        'Representing numbers',
                                        'Mathematical vocabulary and reasoning',
                                    ]],
                                ],
                            ],
                            [
                                'title' => '3. World Around Us (WAU)',
                                'paragraphs' => [
                                    'Helping children understand themselves, their surroundings and the world they live in.',
                                    'Children explore:',
                                    ['list' => [
                                        'Personal health and wellbeing',
                                        'Hygiene and cleanliness',
                                        'Healthy habits and nutrition',
                                        'Physical activity and movement',
                                        'Nature and the environment',
                                        'Everyday experiences and real-life situations',
                                    ]],
                                ],
                            ],
                        ],
                    ],
                    [
                        'title' => '2. How We Teach and Learn',
                        'paragraphs' => [
                            'We follow a structured approach to lesson planning, with each unit organised around clear learning objectives.',
                            'Our lessons are designed to build on children\'s prior knowledge and gradually introduce new concepts and skills.',
                            'Our learning process includes:',
                            ['list' => [
                                'Introduction to Learning: Teachers introduce topics, key vocabulary and new concepts.',
                                'Guided Instruction: Teachers demonstrate, explain and model the skills children are expected to develop.',
                                'Practical Activities: Children explore concepts through hands-on tasks, games and classroom activities.',
                                'Discussion and Interaction: Teachers encourage children to answer questions, communicate ideas and explain their thinking.',
                                'Plenary and Review: Children revisit important learning points and demonstrate their understanding.',
                            ], 'style' => 'check'],
                        ],
                    ],
                    [
                        'title' => '3. Learning Through Practical Experiences',
                        'paragraphs' => [
                            'We believe children understand concepts more effectively when they have opportunities to explore and practise what they learn.',
                            'Our Pearson lesson plans incorporate a variety of meaningful classroom experiences.',
                        ],
                        'children' => [
                            [
                                'title' => 'English Activities',
                                'paragraphs' => [
                                    'Letter formation, vocabulary games, storytelling and reading activities.',
                                ],
                            ],
                            [
                                'title' => 'Mathematics Activities',
                                'paragraphs' => [
                                    'Counting, sorting, comparing quantities and practical number activities.',
                                ],
                            ],
                            [
                                'title' => 'WAU Activities',
                                'paragraphs' => [
                                    'Learning about hygiene, healthy habits and personal wellbeing.',
                                ],
                            ],
                            [
                                'title' => 'Active Learning',
                                'paragraphs' => [
                                    'Movement, exploration, teamwork and learning through experience.',
                                ],
                            ],
                        ],
                    ],

                    [
                        'title' => '4. Developing Essential Skills',
                        'paragraphs' => [
                            'Beyond subject knowledge, our curriculum provides opportunities for children to develop important skills for lifelong learning.',
                            ['table' => [
                                'headers' => ['Skills', 'Learning Development'],
                                'rows' => [
                                    ['Communication', 'Listening, speaking and expressing ideas'],
                                    ['Early Literacy', 'Recognising letters, sounds and developing writing skills'],
                                    ['Numeracy', 'Understanding numbers, quantities and comparisons'],
                                    ['Critical Thinking', 'Observing, comparing and answering questions'],
                                    ['Problem-Solving', 'Exploring different ways to complete tasks'],
                                    ['Social Development', 'Sharing, cooperating and taking truns'],
                                    ['Physical Development', 'Improving movement and coordination'],
                                    ['Independence', 'Building confidence in age-appropriate tasks'],
                                ],
                            ]],
                        ],
                    ],
                    [
                        'title' => '5. Assessment and Learning Progress',
                        'paragraphs' => [
                            'At GSIS, we recognise that every child develops at their own pace.',
                            "Teachers observe children's learning throughtout lessons and activities to understand their progress and indentify areas where additional support or further challenges may be appropriate.",
                            'We focus on:',

                            [
                                'list' => [
                                    'Understanding of key concepts and vocabulary.',
                                    'Participation in classroom activities.',
                                    'Ability to respond to questions.',
                                    'Deveopment of subject-specific skills.',
                                    'Application of previously learned knowledge.',
                                    'Progress towards the intended learning objectives.'
                                ]
                            ],


                            "These observations help teachers plan appropriate learning experiences and support children's continued development.",
                        ],
                    ],
                ],
                'principal-message' => [
                    [
                        'title' => 'Early Years Foundation Stage',
                        'paragraphs' => [
                            "At Global Stars International School (GSIS), we believe that a child's first experiences of school play an important role in shaping their attitude towards learning and their development in the years ahead. We provide a safe, caring and stimulating environment where young children feel welcomed, valued and confident as they begin their educational journey.",
                            "As an officially affiliated Pearson school, GSIS follows the Pearson curriculum and uses Pearson's teaching programmes, lesson plans and assessment materials to ensure a structured and consistent approach to learning. Our Early Years programme provides children with a strong foundation in English, Mathematics and their understanding of the world, while supporting their overall development through a variety of meaningful learning experiences.
                        Our approach to teaching recognises that young children learn through both guided instruction and active exploration. Through a combination of structured classroom activities, play-based learning, practical experiences and creative activities, children are encouraged to ask  questions, investigate, communicate their ideas and develop an understanding of the world around them. Our teachers carefully plan and guide learning activities to suit children's different stages of development, interests and abilities.
                        ",
                            "We place equal importance on children's personal, social and emotional development. Alongside developing early literacy, numeracy and communication skills, we encourage independence, confidence, creativity, cooperation and positive relationships with others. Good habits, respect, responsibility and kindness are also encouraged as part of everyday school life.
                        At GSIS, we recognise that every child develops at their own pace. Our teachers observe children's progress, identify their learning needs and provide appropriate guidance and encouragement to help them move forward. We aim to create an inclusive learning environment in which every child has opportunities to participate, explore and achieve.
                        ",
                            "We understand that the Early Years are an important foundation for lifelong learning. Our aim is not only to prepare children academically for Primary education but also to help them become curious, confident and responsible young learners who are ready to take on new challenges.
                        We also believe that children's development is best supported when parents and teachers work together. We value open communication and a close partnership with families to ensure that every child receives the care, guidance and encouragement needed throughout their early learning journey.
                        ",
                            "At Global Stars International School, we are committed to helping every child build a strong foundation for a bright future. We look forward to welcoming you and your child to our GSIS family.",
                        ]
                    ],
                ],
            ],

            'primary' => [
                'name' => 'Primary',

                'overview' => [

                    // [
                    //     'title' => 'Primary (Overview Key Stage 1 & 2)',
                    // ],
                    'children' => [
                        'title' => 'Building Knowledge, Confidence and a Love of Learning',
                        'paragraphs' => [
                            "The Primary years are an important stage in every child's educational journey. At GSIS, we aim to provide a supportive and engaging learning environment where students can develop essential knowledge, build confidence and become active, independent learners.",
                            'Our Primary programme follows the Pearson Edexcel iPrimary curriculum, an international learning programme designed for students aged 5 - 11. It provides a structured approach to developing subject knowledge, understanding and essential skills that support students throughout their education.',
                        ],
                    ],

                    [
                        'title' => 'Our Approach to Primary Education',
                        'paragraphs' => [
                            'At GSIS, we believe that children learn best when they are encouraged to ask questions, explore ideas, share their thoughts and take an active part in the learning process.',
                            'Our approach aims to help students:',
                            ['list' => [
                                'Build strong foundations in English, Mathematics and Science.',
                                'Develop communication, problem-solving and critical-thinking skills.',
                                'Exploring technology and develop responsible digital skills.',
                                'Understand different perspectives andd become more aware of the world around them.',
                                'Grow in confidence, independence and responsibility.',
                            ]],
                            'Through structured lessons and meaningful learning experiences, students are encouraged to participate, express their ideas, work with others and gradually take greater responsibility for their own learning.',
                        ],
                    ],

                    [
                        'title' => 'Our Primary Key Stages',
                        'paragraphs' => [
                            'The British curriculum organises primary education into two stages: Key Stage 1 and Key Stage 2. Each stage represents an important period of learning and development, helping students build on their knowledge and prepare for the next stage of their education.',
                        ],
                        'children' => [
                            [
                                'title' => 'Key Stage 1 (Year 1 - 2: Age 5 - 7)',
                                'paragraphs' => [
                                    'Key Stage 1 focuses on establishing strong foundations in learning. Students develop essential literacy and numeracy skills while building their understanding of the world around them.',
                                    'During this stage, students are encouraged to develop communication skills, explore new ideas, ask questions and become more confident in their learning.',
                                ],
                            ],
                            [
                                'title' => 'Key Stage 2 (Year 3 - 6: Age 7 - 11)',
                                'paragraphs' => [
                                    'Key Stage 2 builds on the foundations established in Key Stage 1. Students develop deeper subject knowledge, strengthen their understanding and become increasingly independent learners.',
                                    'They are encouraged to apply their knowledge, think critically, solve problems, communicate ideas and explore a wider range of concepts. This stage also helps prepare students for the transition to lower secondary education.',
                                ],
                            ],
                        ],
                    ],

                    [
                        'title' => 'Learning Beyond the Classroom',
                        'paragraphs' => [
                            "At GSIS, we believe that children's development goes beyond academic learning. Alongside their core curriculum, Primary students also have opportunities to learn through Physical Education (PE), Arts and Chinese.",
                            "Together, these subjects contribute to students' wider learning experiences and support their physical, creative and personal development.",
                        ],
                    ],

                    [
                        'title' => 'Preparing for the Next Stage',
                        'paragraphs' => [
                            'Our aim is to help students develop a positive attitude towards learning and a strong foundation for future education.',
                            'By nurturing knowledge, essential skills, confidence and responsibility, we support students as they grow into knowledgeable, capable and well-rounded individuals.',
                        ],


                    ]

                ],
                'curriculum' => [
                    [
                        'title' => 'A Strong Foundation for Lifelong Learning',
                        'paragraphs' => [
                            'At GSIS, our Primary programme follows the Pearson Edexcel iPrimary curriculum. Designed for international learners, iPrimary provides a structured learning pathway that supports students in developing subject knowledge, understanding and transferable skills.',
                            "Our Primary curriculum includes five subject areas: English, Mathematics, Science, Computing and Global Citizenship. Each subject contributes to students' academic development and helps them build the knowledge and skills needed for further learning.",
                        ],
                    ],
                    [
                        'title' => 'Our Five Curriculum Subjects',
                        'children' => [
                            [
                                'title' => 'English',
                                'paragraphs' => [
                                    'English is an essential part of learning across the curriculum. The Pearson Edexcel iPrimary English curriculum is designed specifically for students whose first language is not English and who study most of their subjects in English.',
                                    'It combines approaches from first-language English teaching with English as an Additional Language (EAL) progression, scaffolding and support.',
                                    'Through English, students develop their language skills and become better prepared to communicate effectively and continue their studies in English.'
                                ],
                            ],
                            [
                                'title' => 'Mathematics',
                                'paragraphs' => ['Mathematics helps students develop logical thinking, accuracy and problem-solving skills.', 'The Pearson Edexcel iPrimary Mathematics curriculum is an internationalised and updated version of the English National Curriculum (2014). It provides a strong foundation in mathematical concepts and introduces and reinforces knowledge that supports progression to lower secondary education and International GCSE Mathematics.'],
                            ],
                            [
                                'title' => 'Science',
                                'paragraphs' => [
                                    'Science encourages students to explore the world around them, ask questions and develop an understanding of scientific ideas.',
                                    'The Pearson Edexcel iPrimary Science curriculum places a strong emphasis on scientific enquiry and enquiry-based learning. Its content is based on the English National Curriculum (2014), with international learners in mind.',
                                    'Through Science, students are encouraged to develop curiosity, investigate questions and build their scientific understanding.'
                                ]
                            ],
                            [
                                'title' => 'Computing',
                                'paragraphs' => [
                                    'Computing helps students understand the fundamental principles and concepts of computer science and information technology.',
                                    'The Pearson Edexcel iPrimary Computing programme aims to develop students as responsible, confident and creative users of information and communication technology.',
                                    'It also supports the development of knowledge and skills that can prepare students for further study and an increasingly digital world.'
                                ]
                            ],
                            [
                                'title' => 'Global Citizenship',
                                'paragraphs' => [
                                    'Global Citizenship encourages students to understand the wider world and consider different perspectives.',
                                    'The Pearson Edexcel Global Citizenship programme is designed to encourage discussion, collaboration and critical thinking about a wide range of global issues. It presents thought-provoking topics in a sensitive way and encourages students to consider different viewpoints.',
                                    'Through this subject, students develop transferable skills and broaden their understanding of the world around them.'
                                ]
                            ],

                        ],
                    ],
                    [
                        'title' => 'Additional Learning Subjects at GSIS',
                        'paragraphs' => [
                            "Alongside the Pearson Edexcel iPrimary subjects, GSIS provides additional learning subjects to support student's wider development",
                        ],
                        'children' => [
                            [
                                'title' => 'History and Geography',
                                'paragraphs' => [
                                    'Through History and Geography, students develop a deeper understanding of the world, its people, places and environments, both past and present. They explore local and international topics that help them connect what they learn in the classroom with the world around them.'
                                ],
                                'child_marker' => 'arrow',
                                'children' => [
                                    [
                                        'title' => 'History',
                                        'paragraphs' => [
                                            'History encourages students to investigate the past and understand how people, events and societies have changed over time. Through historical enquiry, students learn to ask meaningful questions, explore causes and consequences, recognise similarities and differences, and consider why particular events are significant.',
                                            'By studying local and world history, students gradually develop an understanding of chronological order and how events from different periods are connected.'
                                        ],
                                    ],
                                    [
                                        'title' => 'Geography',
                                        'paragraphs' => [
                                            'Geography helps students discover more about their local surroundings and the wider world. Students develop geographical knowledge and practical skills as they explore different places, environments and the relationships between people and their surroundings.',
                                            'Their learning covers both physical and human geography. Topics may include natural features such as rivers, mountains, volcanoes and earthquakes, as well as climate, biomes and the water cycle. Students also explore human geography, including settlements, land use, economic activities, trade and the distribution of natural resources such as energy, food, minerals and water.',
                                            'Through geographical activities and fieldwork, students have opportunities to observe, investigate and apply their knowledge to real-world environments.'
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'title' => 'Myanmar Language',
                                'paragraphs' => [
                                    'Myanmar Language supports students in developing their reading, writing, speaking and communication skills in their national language. It also helps them appreciate Myanmar\'s language and cultural heritage.'
                                ],
                            ],
                            [
                                'title' => 'Music',
                                'paragraphs' => [
                                    'Music gives students opportunities to enjoy and explore music through singing songs and playing musical instruments. These experiences encourage musical expression, listening skills, creativity and confidence.'
                                ],
                            ],
                            [
                                'title' => 'Art',
                                'paragraphs' => [
                                    'Art encourages students to express their creativity through a variety of activities, including art and craft, sketching and drawing. Students have opportunities to explore ideas, practise artistic techniques and develop their imagination.'
                                ],
                            ],
                            [
                                'title' => 'Physical Education (PE)',
                                'paragraphs' => [
                                    'Physical Education supports students\' physical development through movement and physical activities. Students learn basic physical skills while developing the importance of taking turns, following rules and working as a team.'
                                ],
                            ],
                        ],
                    ],
                ],
                'principal-message' => [
                    [
                        'title' => 'Primary Education',
                        'paragraphs' => [
                            "At Global Stars International School (GSIS), we believe that primary education is an important stage in a child's academic and personal development. It is a time when children build essential knowledge, develop new skills and begin to understand their strengths and interests. We aim to provide a supportive, engaging and well-structured learning environment where every child is encouraged to achieve their potential.",
                            "As an officially affiliated Pearson school, GSIS follows the Pearson curriculum and uses Pearson's prescribed teaching programmes, lesson plans and assessment materials. Our Primary programme provides a broad and balanced education designed to develop students' knowledge and understanding across a range of subjects while establishing strong foundations in English, Mathematics, Science and other areas of learning.",
                            "Our teaching approach combines clear instruction, practical activities, collaborative learning and opportunities for independent work. Students are encouraged to participate actively in lessons, ask questions, share ideas, solve problems and apply what they have learned in different situations. Through these experiences, they develop essential skills in communication, critical thinking, creativity and problem-solving.",
                            "We recognise that every child has individual learning needs, abilities and interests. Our teachers monitor students' progress through regular assessments and classroom activities, providing guidance and support to help them improve. We encourage students to take responsibility for their learning, develop good study habits and become increasingly independent and confident learners.",
                            "Academic achievement is an important part of our Primary programme, but we also believe that education should develop the whole child. We place importance on good character, discipline, respect, responsibility, cooperation and positive relationships. Through classroom learning and everyday school experiences, students learn to work with others, respect different perspectives and contribute positively to their school community.",
                            "Our aim is to ensure that students leave the Primary stage with a solid academic foundation, essential learning skills and the confidence to face new challenges as they progress to Secondary education.",
                            "We also value the partnership between school and home. By maintaining open communication and working closely with parents, we can support each child's progress and create a positive learning experience throughout their primary years.",
                            "At Global Stars International School, we are committed to nurturing knowledgeable, responsible and well-rounded students who are prepared for the next stage of their education and beyond. We look forward to being part of every child's journey towards a successful future.",
                        ],
                    ],
                ],
            ],

            'secondary' => [
                'name' => 'Secondary',
                'overview' => [
                    // [
                    //     'title' => 'SECONDARY SCHOOL OVERVIEW & KEY STAGES',
                    // ],
                    'children' => [
                        'title' => 'Developing Knowledge, Confidence and Future Readiness',
                        'paragraphs' => [
                            'Secondary education is an important stage in preparing students for further study and future opportunities. At GSIS, we aim to provide a supportive and engaging learning environment where students can strengthen their academic knowledge, develop independent thinking and build the skills needed to face new challenges with confidence.',
                            'Our Secondary programme follows the British curriculum pathway, with Pearson Edexcel iLowerSecondary for Years 7 - 9 and Pearson Edexcel International GCSE for Years 10 - 11.',
                            'Through a broad range of academic subjects and additional learning experiences, students are encouraged to become thoughtful, responsible and motivated learners.'
                        ],
                    ],

                    [
                        'title' => 'Our Approach to Secondary Education',
                        'paragraphs' => [
                            'At GSIS, we believe that secondary education should help students grow both academically and personally. As students progress through each stage, they are encouraged to take greater responsibility for their learning, express their ideas clearly and apply their knowledge in different contexts.',
                            'Our approach aims to support students in developing:',
                            ['list' => [
                                'Strong subject knowledge and understanding.',
                                'English communication and language skills.',
                                'Critical thinking, problem-solving and analytical skills.',
                                'Independent learning, research and study habits.',
                                'Digital awareness and responsible use of technology.',
                                'Confidence, collaboration and personal responsibility.'
                            ]],
                        ],
                    ],
                    [
                        'title' => 'Our Secondary Key Stages',
                        'paragraphs' => [
                            'The British curriculum organises secondary education into three stages: Key Stage 3, Key Stage 4 and Key Stage 5. Each stage supports students as they progress from broad subject learning towards more specialised study and preparation for future pathways.'
                        ],
                    ],
                    [
                        'title' => 'Key Stage 3 (Years 7 – 9: Ages 11 – 14)',
                        'paragraphs' => [
                            'Key Stage 3 provides a broad foundation for secondary education. Students study a range of subjects through the Pearson Edexcel iLowerSecondary curriculum, including English, Mathematics, Science, Computing and Global Citizenship.',
                            'During these years, students build on their previous learning, strengthen essential subject knowledge and develop the confidence to explore ideas, ask questions and solve problems.',
                            'They are also encouraged to develop independent learning habits, communicate effectively and understand different perspectives.'
                        ],
                    ],
                    [
                        'title' => 'Key Stage 4 (Years 10 – 11: Ages 14 – 16)',
                        'paragraphs' => [
                            'Key Stage 4 is the stage at which students prepare for Pearson Edexcel International GCSE examinations.',
                            'Students study selected subjects in greater depth, developing the knowledge, understanding and examination skills required for their chosen qualifications.',
                            'The International GCSE programme encourages students to apply concepts, analyse information, think critically and demonstrate their understanding through formal assessment.',
                            'Successful completion of this stage provides a foundation for progression to further education, including International A Level pathways.'
                        ],

                    ],
                    [
                        'title' => 'Key Stage 5 (Years 12 – 13: Ages 16 – 18)',
                        'paragraphs' => [
                            'Key Stage 5 represents the next stage of secondary education, where students typically move towards more specialised study and prepare for higher education or other future pathways.',
                            'Within the Pearson pathway, students may progress to Pearson Edexcel International A Level qualifications, which allow them to study selected subjects in greater depth.',
                            'This stage encourages academic independence, subject expertise, research and analytical thinking, helping students prepare for the demands of university-level study and future careers.'
                        ],
                    ],
                ],

                'curriculum' => [
                    [
                        'title' => 'Key Stage 3 Curriculum (Years 7 – 9)',
                        'paragraphs' => [
                            'During Key Stage 3, students follow the Pearson Edexcel iLowerSecondary curriculum, an international programme based on the UK National Curriculum for learners aged 11 - 14.',
                            'The curriculum covers five main subject areas: English, Mathematics, Science, Computing and Global Citizenship. Alongside these subjects, GSIS provides additional learning in History, Geography, Myanmar Language, Chinese, Art, Music and Physical Education.',
                            'Through this broad curriculum, students develop essential academic knowledge, practical skills and a wider understanding of the world. They are encouraged to ask questions, explore different ideas, work collaboratively and become increasingly independent learners. The knowledge and skills developed during this stage provide a foundation for progression to International GCSE studies.',
                        ],
                        'children' => [
                            [
                                'title' => 'English',
                                'paragraphs' => [
                                    'The Pearson Edexcel iLowerSecondary English curriculum supports students in developing the language and communication skills needed for learning and everyday situations.',
                                    'Students develop their reading, writing, speaking and listening skills through a range of texts and learning activities. They are encouraged to understand different forms of communication, express their ideas clearly, use appropriate vocabulary and grammar, and communicate with greater confidence.',
                                    'The programme helps students strengthen their ability to use English effectively across different contexts and prepares them for further academic study.',
                                ],
                            ],
                            [
                                'title' => 'Mathematics',
                                'paragraphs' => [
                                    "The Pearson Edexcel iLowerSecondary Mathematics curriculum develops students' understanding of mathematical concepts and their ability to apply mathematical knowledge to different situations.",
                                    'Students explore areas such as number, algebra, geometry, measures and statistics. They develop logical reasoning, mathematical fluency and problem-solving skills while learning to recognise patterns, make connections and explain their mathematical thinking.',
                                    'The curriculum provides a progressive foundation for the study of Mathematics at International GCSE level.',
                                ],
                            ],
                            [
                                'title' => 'Science',
                                'paragraphs' => [
                                    'The Pearson Edexcel iLowerSecondary Science curriculum encourages students to understand the natural world through scientific knowledge and enquiry.',
                                    'Students explore the three main areas of Biology, Chemistry and Physics while developing their ability to ask scientific questions, investigate ideas, interpret information and evaluate evidence.',
                                    'Scientific enquiry is an important part of learning. Students are encouraged to develop observation, investigation and analytical skills, helping them understand scientific concepts and apply their knowledge to different situations.',
                                ],
                            ],
                            [
                                'title' => 'Computing',
                                'paragraphs' => [
                                    'The Pearson Edexcel iLowerSecondary Computing curriculum introduces students to the principles of computer science and the wider use of digital technology.',
                                    'Students develop their understanding of computational thinking, algorithms, programming and how digital systems work. They are encouraged to analyse problems, develop logical solutions and use technology creatively and responsibly.',
                                    'Through Computing, students build the knowledge and digital skills needed to participate confidently in an increasingly technology-driven world.',
                                ],
                            ],
                            [
                                'title' => 'Global Citizenship',
                                'paragraphs' => [
                                    'Global Citizenship encourages students to explore issues that affect people, communities and the wider world.',
                                    'Through discussion, research and collaborative activities, students consider different perspectives, examine global challenges and develop their own informed opinions. They are encouraged to think critically, communicate ideas and understand how individual and collective actions can make a difference.',
                                    'The subject supports the development of critical thinking, collaboration and responsible global awareness.',
                                ],
                            ],
                            [
                                'title' => 'History',
                                'paragraphs' => [
                                    'History helps students develop an understanding of the past and how people, societies and events have shaped the world we live in today.',
                                    'Through historical enquiry, students learn to ask meaningful questions, examine evidence and consider different interpretations of historical events. They explore concepts such as change and continuity, cause and consequence, similarity and difference, and historical significance.',
                                    'By studying local and international history, students develop a broader historical perspective and an understanding of how events from different periods are connected.',
                                ],
                            ],
                            [
                                'title' => 'Geography',
                                'paragraphs' => [
                                    "Geography develops students' knowledge and understanding of the world, its people, places and environments.",
                                    'Students explore both physical and human geography, including natural features, environmental processes, settlements, land use and the relationship between people and their surroundings.',
                                    'They also develop geographical skills such as interpreting maps, analysing information, observing environments and investigating geographical questions. These experiences help students understand how places and environments are connected and change over time.',
                                ],
                            ],
                            [
                                'title' => 'Myanmar Language',
                                'paragraphs' => [
                                    'Myanmar Language supports students in strengthening their ability to communicate effectively in their national language.',
                                    "Students develop their reading, writing, speaking and comprehension skills while building a deeper appreciation of Myanmar's language, literature and cultural heritage.",
                                ]
                            ],
                            [
                                'title' => 'Chinese',
                                'paragraphs' => [
                                    'Chinese provides students with an opportunity to learn another language and develop their communication skills.',
                                    'Through language learning, students build vocabulary, practise listening and speaking, and develop their understanding of written Chinese. They are also introduced to aspects of Chinese culture, encouraging an appreciation of different languages and cultural perspectives.',
                                ]
                            ],
                            [
                                'title' => 'Art',
                                'paragraphs' => [
                                    'Art encourages students to explore their creativity and express ideas through visual work.',
                                    'Students participate in activities such as drawing, sketching and art and craft. They have opportunities to experiment with different materials and techniques, develop artistic skills and communicate their ideas through creative expression.',
                                ]
                            ],
                            [
                                'title' => 'Music',
                                'paragraphs' => [
                                    'Music provides students with opportunities to explore and enjoy music through singing songs and playing musical instruments.',
                                    'Students develop their listening skills, musical understanding and ability to express themselves through performance. These experiences encourage creativity, confidence and an appreciation of music.',
                                ]
                            ],
                            [
                                'title' => 'Physical Education (PE)',
                                'paragraphs' => [
                                    "Physical Education supports students' physical development and encourages participation in a range of physical activities.",
                                    'Students develop basic physical skills and learn the importance of taking turns, following rules and working as part of a team. Through participation and cooperation, they build confidence, coordination, respect for others and an understanding of healthy, active lifestyles.'
                                ]
                            ],
                        ],
                    ],
                    [
                        'title' => 'Key Stage 4 Curriculum (Years 10 – 11)',
                        'paragraphs' => [
                            'During Key Stage 4, students follow the Pearson Edexcel International GCSE programme. Designed for international learners aged 14 - 16, International GCSE qualifications provide opportunities for students to develop subject knowledge, strengthen analytical and problem-solving abilities, and prepare for further academic study.',

                            'Students study selected subjects in greater depth and develop the knowledge and examination skills required for their chosen qualifications. The subjects offered at GSIS include English as a Second Language, Mathematics, Further Pure Mathematics, Biology, Chemistry, Physics, Information and Communication Technology, Computer Science, Business Studies and Accounting.',
                        ],
                        'children' => [
                            [
                                'title' => 'English as a Second Language (ESL) (4XES2)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE English as a Second Language develops students\' ability to communicate effectively in English.',
                                    'Students strengthen their reading, writing, listening and speaking skills through a variety of contexts. They learn to understand information, express ideas clearly and use appropriate language for different purposes and audiences.',
                                    'The subject supports students in developing the English communication skills needed for further education and wider international communication.',
                                ],
                            ],
                            [
                                'title' => 'Mathematics A (4MA1)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Mathematics A develops students\' understanding of mathematical principles and their ability to apply them to different problems.',
                                    'Students study mathematical concepts and techniques that develop their numerical fluency, logical reasoning and problem-solving abilities. They are encouraged to interpret information, recognise relationships and apply mathematics in both abstract and real-life contexts.',
                                ],
                            ],
                            [
                                'title' => 'Mathematics B (4MB1)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Mathematics B provides students with opportunities to develop and apply mathematical knowledge through a range of topics and problems.',
                                    'The subject strengthens students\' mathematical understanding, reasoning and ability to work accurately with numbers, algebraic relationships and other mathematical concepts.',
                                ],
                            ],
                            [
                                'title' => 'Further Pure Mathematics (4PM1)',
                                'paragraphs' => [
                                    'Further Pure Mathematics provides an opportunity for students to explore more advanced mathematical concepts beyond the standard Mathematics course.',
                                    'Students develop deeper mathematical reasoning and problem-solving skills while exploring more challenging areas of pure mathematics. The subject is particularly relevant to students who have a strong interest in Mathematics and wish to pursue further mathematical study.',
                                ],
                            ],
                            [
                                'title' => 'Biology (4BI1)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Biology develops students\' understanding of living organisms and the processes that sustain life.',
                                    'Students explore biological concepts, including the structure and functions of living organisms, life processes and interactions within the natural world. They also develop scientific enquiry skills, interpret biological information and learn to apply scientific knowledge to different situations.',
                                ],
                            ],
                            [
                                'title' => 'Chemistry (4CH1)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Chemistry introduces students to the composition, properties and behaviour of substances.',
                                    'Students explore chemical principles and reactions, developing an understanding of how materials interact and change. They also strengthen their ability to interpret scientific information, analyse experimental results and apply chemical knowledge to practical and everyday contexts.',
                                ],
                            ],
                            [
                                'title' => 'Physics (4PH1 / 4SD0)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Physics helps students understand the fundamental principles that explain the physical world.',
                                    'Students study areas such as forces, motion, energy, electricity, waves and matter. Through theoretical learning and scientific investigation, they develop analytical thinking, problem-solving and the ability to apply physical principles to different situations.',
                                ],
                            ],
                            [
                                'title' => 'Information and Communication Technology (ICT) (4IT1/01) (4IT1/02)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE ICT develops students\' understanding and practical use of information and communication technology.',
                                    'Students learn how digital applications and systems can be used to organise, process, present and communicate information. They also explore how technology is applied in different settings and develop the ability to use ICT effectively and appropriately.',
                                ],
                            ],
                            [
                                'title' => 'Computer Science (4CP0/01) (4CP0/02)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Computer Science introduces students to the principles and practical applications of computing.',
                                    'Students develop their understanding of computational thinking, algorithms, programming and computer systems. They learn to analyse problems, design logical solutions, write and test programs, and evaluate their effectiveness.',
                                    'The subject builds a foundation for further study in computing and technology-related fields.',
                                ],
                            ],
                            [
                                'title' => 'Business Studies (4BS1/01) (4BS1/02)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Business Studies introduces students to the way businesses operate and make decisions.',
                                    'Students explore areas such as business activity, marketing, finance, operations and the role of people within organisations. They develop the ability to interpret business information, analyse different situations and make reasoned decisions.',
                                    'The subject also helps students understand how businesses respond to opportunities, challenges and changes in their operating environment.',
                                ],
                            ],
                            [
                                'title' => 'Accounting (4AC1)',
                                'paragraphs' => [
                                    'Pearson Edexcel International GCSE Accounting introduces students to the principles and practices of financial recording and reporting.',
                                    'Students learn how financial transactions are recorded, organised and presented. They develop skills in working with financial information, preparing accounts and interpreting financial data to understand the financial position and performance of a business.',
                                    'The subject builds numerical accuracy, attention to detail and an understanding of how accounting information supports business decisions.',
                                ],
                            ],
                        ],
                    ]
                ],
                'principal-message' => [
                    [
                        'title' => 'Secondary Education',
                        'paragraphs' => [
                            "At Global Stars International School (GSIS), we believe that secondary education is a significant stage in preparing students for their future academic and personal lives. During these years, students deepen their knowledge, develop their abilities and begin to take greater responsibility for their learning. We aim to provide a challenging yet supportive learning environment in which students are encouraged to achieve academic success, discover their strengths and develop confidence in their abilities.",
                            "As an officially affiliated Pearson school, GSIS follows the Pearson curriculum, using its prescribed teaching programmes, lesson plans and assessment materials to provide a structured and consistent approach to teaching and learning. Our Secondary programme offers a broad range of subjects that develop students' understanding, subject knowledge and essential academic skills, providing a strong foundation for progression to IGCSE studies",
                            "Our teaching approach encourages active participation, independent thinking and meaningful engagement with subject content. Through classroom discussions, practical activities, research, projects and collaborative learning, students are given opportunities to analyse information, evaluate ideas, solve problems and apply their knowledge in different contexts. We encourage them to become thoughtful learners who can express their opinions clearly and approach challenges with confidence.",
                            "We place strong emphasis on academic progress and achievement. Students' learning is monitored through regular assessments, classroom activities and feedback, enabling teachers to identify areas of strength and areas requiring further development. Through appropriate guidance and support, we help students strengthen their understanding, improve their performance and develop effective study habits.",
                            "Beyond academic learning, we believe that secondary education should also prepare young people to become responsible and respectful members of society. We encourage self-discipline, integrity, independence, leadership, cooperation and respect for different perspectives. Students are given opportunities to develop their communication skills, build positive relationships and understand the importance of making responsible decision.",
                            "As students progress towards the International General Certificate of Secondary Education (IGCSE), we focus on developing the subject knowledge, examination skills and independent learning abilities needed for success in internationally recognised qualifications. We also aim to help students identify their interests and consider the academic pathways that will support their future educational goals.",
                            "At GSIS, we are committed to providing an education that balances academic excellence with personal growth and good character. Our aim is to nurture knowledgeable, confident and responsible young people who are prepared to meet future challenges and contribute positively to society.",
                            "We value the partnership between school and home and believe that effective communication between teachers, parents and students plays an important role in achieving educational success. We warmly welcome families to learn more about our Secondary programme and the opportunities available at Global Stars International School.",
                        ],
                    ],
                ],
            ],
        ];

        return $programs[$slug] ?? abort(404);
    }
}
