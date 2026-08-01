import { Profile, Course, Publication, BookHKI, PkMProject, Certification, Award, Organization, WorkExperience, Project } from '../types';

export const initialProfile: Profile = {
  name: "Agus Setiawan",
  degree: "M.Kom.",
  title: "Dosen Tetap Program Studi Manajemen Informatika",
  institution: "Politeknik Negeri Sriwijaya (POLSRI)",
  department: "Jurusan Manajemen Informatika",
  studyProgram: "D3 & D4 Manajemen Informatika",
  nidn: "0012088801",
  nip: "198808122019031012",
  functionalRank: "Lektor",
  kumPoints: 200,
  employmentStatus: "PNS Kemendikbudristek",
  email: "agus.setiawan@polsri.ac.id",
  officeLocation: "Gedung Manajemen Informatika Lt. 2, Kampus POLSRI Bukit Besar, Jl. Srijaya Negara, Bukit Lama, Kec. Ilir Barat I, Kota Palembang, Sumatera Selatan 30139",
  bio: "Dosen tetap Program Studi Manajemen Informatika, Politeknik Negeri Sriwijaya (Polsri). Fokus riset pada pengembangan sistem informasi terintegrasi, optimasi arsitektur basis data, dan analitika data terapan. Berpengalaman lebih dari 8 tahun dalam mengampu mata kuliah pemrograman web, manajemen database, dan data mining serta aktif memfasilitasi riset terapan dan pengabdian masyarakat berbasis teknologi tepat guna di Sumatera Selatan.",
  scholarStats: {
    citations: 142,
    hIndex: 6,
    i10Index: 4,
    sintaScore3Yr: 34.5,
    sintaScoreOverall: 78.2
  },
  profiles: {
    googleScholar: "https://scholar.google.co.id/citations?user=AgusSetiawanPolsri",
    sinta: "https://sinta.kemdikbud.go.id/authors/profile/6712390",
    scopus: "https://www.scopus.com/authid/detail.uri?authorId=57218902100",
    orcid: "https://orcid.org/0000-0002-1827-3921",
    researchGate: "https://www.researchgate.net/profile/Agus-Setiawan-48"
  },
  avatarUrl: "https://lh3.googleusercontent.com/aida-public/AB6AXuBlQokWDp8hwy_eDQsxM40gJejx2GsSdsIxrflRYBgOExnKNXvp2_3-k3bsyMFQP5EZ2F7NIywbc5UoqkUQxm-5jf5TJUYUWAfTkFapmwzTp2dapX5KiID2Nv64uJiO-QybuSbseFujFaAjSbgdThJ8cjCOXmePga2Q0TVfGAQlUHxYFIu9brUCYM1C9-eyYCqtgAxxH6etoqREiCE398wRb9VhXBU2yw33uZtSUFJwCz8J7lqbx_1Mcw-DJzsSRHyhzA",
  heroImageUrl: "https://lh3.googleusercontent.com/aida-public/AB6AXuBlQokWDp8hwy_eDQsxM40gJejx2GsSdsIxrflRYBgOExnKNXvp2_3-k3bsyMFQP5EZ2F7NIywbc5UoqkUQxm-5jf5TJUYUWAfTkFapmwzTp2dapX5KiID2Nv64uJiO-QybuSbseFujFaAjSbgdThJ8cjCOXmePga2Q0TVfGAQlUHxYFIu9brUCYM1C9-eyYCqtgAxxH6etoqREiCE398wRb9VhXBU2yw33uZtSUFJwCz8J7lqbx_1Mcw-DJzsSRHyhzA",
  statusBadge: "Dosen Tetap • Manajemen Informatika POLSRI",
  academicYear: "Semester Ganjil 2024/2025"
};

export const initialCourses: Course[] = [
  {
    id: "course-1",
    code: "MI4110",
    title: "Data Mining",
    englishTitle: "Data Mining & Knowledge Discovery",
    semester: 4,
    sks: 3,
    category: "Teori & Praktikum",
    program: "D4 Manajemen Informatika",
    description: "Mengajarkan konsep ekstraksi pengetahuan dari dataset berukuran besar menggunakan teknik Klasifikasi, Klasterisasi, Asosiasi Rule, serta implementasi algoritma Machine Learning menggunakan Python dan scikit-learn.",
    prerequisites: "MI2201 Basis Data Terapan & Statistika Dasar",
    learningOutcomes: [
      "Memahami konsep dasar KDD (Knowledge Discovery in Databases) dan siklus analisis data.",
      "Mampu melakukan Data Preprocessing (Cleaning, Normalization, Feature Selection).",
      "Mengimplementasikan algoritma Klasifikasi (Decision Tree, Naive Bayes, KNN, Random Forest).",
      "Mengimplementasikan Klasterisasi (K-Means, DBSCAN) dan Association Rule Mining (Apriori).",
      "Mengevaluasi performa model dengan Accuracy, Precision, Recall, F1-Score, dan ROC-AUC."
    ],
    syllabus: [
      { week: 1, topic: "Pengantar Data Mining & KDD Process", outcomes: "Mahasiswa memahami tahapan data mining dan pemanfaatannya di industri.", subTopics: ["Definisi Data Mining", "Proses CRISP-DM", "Pengenalan Tools Python (Pandas, NumPy)"] },
      { week: 2, topic: "Data Preprocessing & Cleaning", outcomes: "Mahasiswa mampu menangani missing values dan outliers.", subTopics: ["Handling Missing Data", "Data Normalization", "Encoding Categorical Features"] },
      { week: 3, topic: "Exploratory Data Analysis (EDA)", outcomes: "Mahasiswa mampu melakukan visualisasi distribusi data.", subTopics: ["Correlation Matrix", "Boxplot Analysis", "Seaborn & Matplotlib Visualization"] },
      { week: 4, topic: "Klasifikasi: Decision Tree & Random Forest", outcomes: "Mahasiswa mampu membangun model klasifikasi berbasis pohon keputusan.", subTopics: ["Entropy & Gini Index", "Pruning Techniques", "Ensemble Random Forest"] },
      { week: 5, topic: "Klasifikasi: Naive Bayes & K-Nearest Neighbors", outcomes: "Mahasiswa memahami klasifikasi probabilistik dan distance-based.", subTopics: ["Bayes Theorem", "Euclidean & Manhattan Distance", "K-Value Optimization"] },
      { week: 6, topic: "Evaluasi Model & Confusion Matrix", outcomes: "Mahasiswa mampu mengukur akurasi dan presisi model.", subTopics: ["Confusion Matrix", "ROC Curve & AUC", "K-Fold Cross Validation"] },
      { week: 7, topic: "Klasterisasi: K-Means Clustering", outcomes: "Mahasiswa mampu membagi data tanpa label ke dalam cluster.", subTopics: ["Elbow Method", "Silhouette Score", "Cluster Profiling"] },
      { week: 8, topic: "Evaluasi Tengah Semester (UTS)", outcomes: "Penilaian kompetensi praktikum dan teori.", subTopics: ["Ujian Praktikum Coding Python"] }
    ],
    recommendedTextbooks: [
      "Han, J., Kamber, M., & Pei, J. (2012). Data Mining: Concepts and Techniques (3rd ed.). Morgan Kaufmann.",
      "Tan, P. N., Steinbach, M., & Kumar, V. (2018). Introduction to Data Mining. Pearson."
    ],
    materialsUrl: "https://elearning.polsri.ac.id/course/view.php?id=4110",
    iconName: "BrainCircuit"
  },
  {
    id: "course-2",
    code: "MI3105",
    title: "Analitika Data",
    englishTitle: "Applied Data Analytics & Visualization",
    semester: 5,
    sks: 3,
    category: "Teori & Praktikum",
    program: "D4 Manajemen Informatika",
    description: "Fokus pada pengolahan business intelligence, analisis statistik deskriptif dan inferensial, pemodelan regresi, serta pembuatan dashboard interaktif menggunakan Tableau dan Power BI.",
    prerequisites: "Statistika Terapan & Basis Data",
    learningOutcomes: [
      "Menguasai teknik pembersihan dan transformasi data bisnis (ETL).",
      "Membuat KPI Dashboard interaktif berbasis Power BI & Streamlit.",
      "Menganalisis tren deret waktu (Time Series) dan prediksi bisnis.",
      "Menyajikan story-telling data bagi jajaran manajemen."
    ],
    syllabus: [
      { week: 1, topic: "Foundations of Business Analytics", outcomes: "Memahami peran data analytics dalam pengambilan keputusan bisnis.", subTopics: ["Descriptive, Predictive & Prescriptive Analytics", "Data Pipeline Overview"] },
      { week: 2, topic: "ETL & Data Transformation", outcomes: "Mampu menggunakan Power Query untuk membersihkan data.", subTopics: ["Extract, Transform, Load", "Handling Dirty Data in Power BI"] },
      { week: 3, topic: "Data Visualisation & Dashboard Design", outcomes: "Prinsip visualisasi data yang efektif.", subTopics: ["Gestalt Principles", "Color Theory for Charts", "Dashboard UX"] }
    ],
    recommendedTextbooks: [
      "Few, S. (2019). Show Me the Numbers: Designing Tables and Graphs to Enlighten. Analytics Press."
    ],
    materialsUrl: "https://elearning.polsri.ac.id/course/view.php?id=3105",
    iconName: "BarChart3"
  },
  {
    id: "course-3",
    code: "MI3201",
    title: "Rekayasa Perangkat Lunak",
    englishTitle: "Software Engineering Principles",
    semester: 3,
    sks: 3,
    category: "Teori & Praktikum",
    program: "D3 & D4 Manajemen Informatika",
    description: "Membahas metodologi pengembangan perangkat lunak (Agile/Scrum, Waterfall), pemodelan UML, estimasi biaya software, hingga pengujian perangkat lunak (Blackbox & Whitebox Testing).",
    prerequisites: "Pemrograman Terstruktur",
    learningOutcomes: [
      "Memahami Software Development Life Cycle (SDLC) modern.",
      "Menyusun dokumen Software Requirement Specification (SRS) IEEE 830.",
      "Memodelkan arsitektur aplikasi dengan UML (Use Case, Class, Sequence Diagram).",
      "Menerapkan metode Scrum dalam kerja tim proyek perangkat lunak."
    ],
    syllabus: [
      { week: 1, topic: "Pengantar Software Engineering & SDLC", outcomes: "Memahami urgensi krisis perangkat lunak dan solusi rekayasa.", subTopics: ["Waterfall vs Agile", "Scrum Framework Basics"] },
      { week: 2, topic: "Analisis Kebutuhan Sistem & SRS", outcomes: "Menyusun dokumen SRS yang jelas.", subTopics: ["Functional & Non-Functional Requirements", "IEEE 830 Standard"] }
    ],
    recommendedTextbooks: [
      "Pressman, R. S., & Maxim, B. R. (2020). Software Engineering: A Practitioner's Approach (9th ed.). McGraw-Hill."
    ],
    materialsUrl: "https://elearning.polsri.ac.id/course/view.php?id=3201",
    iconName: "CodeXml"
  },
  {
    id: "course-4",
    code: "MI2201",
    title: "Basis Data Terapan",
    englishTitle: "Advanced Database Systems & NoSQL",
    semester: 2,
    sks: 4,
    category: "Teori & Praktikum",
    program: "D3 Manajemen Informatika",
    description: "Perancangan basis data relasional tingkat lanjut (Relational Database Design), optimasi kueri SQL, Stored Procedure, Triggers, Indexing, serta pengenalan basis data NoSQL (MongoDB).",
    prerequisites: "Konsep Basis Data Dasar",
    learningOutcomes: [
      "Melakukan normalisasi basis data hingga 3NF / BCNF.",
      "Menulis DDL, DML, Stored Procedure, dan Trigger kompleks di PostgreSQL / MySQL.",
      "Melakukan Query Optimization dan Indexing untuk efisiensi kecepatan akses.",
      "Mengoperasikan MongoDB untuk penyimpanan document-oriented NoSQL."
    ],
    syllabus: [
      { week: 1, topic: "Perancangan ERD & Normalisasi Database", outcomes: "Merancang skema fisik basis data tanpa redundansi.", subTopics: ["ERD to Relational Mapping", "1NF, 2NF, 3NF Normalization"] }
    ],
    recommendedTextbooks: [
      "Elmasri, R., & Navathe, S. B. (2017). Fundamentals of Database Systems (7th ed.). Pearson."
    ],
    materialsUrl: "https://elearning.polsri.ac.id/course/view.php?id=2201",
    iconName: "Database"
  },
  {
    id: "course-5",
    code: "MI2103",
    title: "Pemrograman Web Lanjut",
    englishTitle: "Advanced Web Development & Frameworks",
    semester: 3,
    sks: 4,
    category: "Teori & Praktikum",
    program: "D3 Manajemen Informatika",
    description: "Pengembangan aplikasi web modern full-stack menggunakan React / Vue.js di sisi frontend, RESTful API berbasis Node.js / Express / Laravel di sisi backend, serta autentikasi JWT dan deployment.",
    prerequisites: "Pemrograman Web Dasar (HTML, CSS, JS)",
    learningOutcomes: [
      "Membangun arsitektur Single Page Application (SPA) dengan React & TypeScript.",
      "Merancang REST API dengan otentikasi JWT dan CORS handling.",
      "Mengintegrasikan ORM (Prisma / Eloquent) dengan basis data SQL.",
      "Melakukan deployment aplikasi web ke cloud platform (Vercel / Cloud Run)."
    ],
    syllabus: [
      { week: 1, topic: "Arsitektur Client-Server & REST API Concepts", outcomes: "Memahami komunikasi HTTP, JSON payload, dan status codes.", subTopics: ["HTTP Methods", "RESTful Principles", "Postman Testing"] }
    ],
    recommendedTextbooks: [
      "Banks, A., & Porcello, E. (2020). Learning React: Modern Patterns for Developing React Apps. O'Reilly."
    ],
    materialsUrl: "https://elearning.polsri.ac.id/course/view.php?id=2103",
    iconName: "Globe"
  },
  {
    id: "course-6",
    code: "MI1102",
    title: "Algoritma & Struktur Data",
    englishTitle: "Algorithms & Data Structures",
    semester: 1,
    sks: 3,
    category: "Teori & Praktikum",
    program: "D3 & D4 Manajemen Informatika",
    description: "Konsep dasar pemecahan masalah komputasional, kompleksitas algoritma (Big-O Notation), serta implementasi struktur data Array, Linked List, Stack, Queue, Tree, dan Graph menggunakan C++ & Python.",
    prerequisites: "Tanpa Syarat (Mata Kuliah Dasar)",
    learningOutcomes: [
      "Menganalisis kompleksitas waktu dan ruang algoritma (Big-O Notation).",
      "Menerapkan struktur data linear (Stack, Queue, Linked List).",
      "Menerapkan algoritma pencarian (Binary Search) dan pengurutan (QuickSort, MergeSort).",
      "Mengimplementasikan pemrosesan struktur pohon (Binary Search Tree) dan Graf."
    ],
    syllabus: [
      { week: 1, topic: "Pengantar Algoritma & Notasi Big-O", outcomes: "Mampu menganalisis efisiensi algoritma sederhana.", subTopics: ["Time & Space Complexity", "Big-O Notation Basics"] }
    ],
    recommendedTextbooks: [
      "Cormen, T. H., Leiserson, C. E., Rivest, R. L., & Stein, C. (2009). Introduction to Algorithms (3rd ed.). MIT Press."
    ],
    materialsUrl: "https://elearning.polsri.ac.id/course/view.php?id=1102",
    iconName: "Cpu"
  }
];

export const initialPublications: Publication[] = [
  {
    id: "pub-1",
    title: "Optimasi Query MongoDB untuk Sistem Informasi Akademik Skala Menengah",
    authors: ["Agus Setiawan", "Rahmat Hidayat", "Siti Nurjanah"],
    year: 2024,
    journalOrConference: "Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK)",
    publisher: "Fakultas Ilmu Komputer Universitas Brawijaya",
    type: "Jurnal",
    indexation: "SINTA 2",
    doi: "10.28989/jtiik.v11i2.1892",
    url: "https://doi.org/10.28989/jtiik.v11i2.1892",
    citationCount: 14,
    abstract: "Penggunaan basis data NoSQL seperti MongoDB semakin populer untuk aplikasi akademik karena skema yang fleksibel. Namun, performa query agregasi pada dataset berkuran >500 ribu record sering mengalami pembengkakan latency. Penelitian ini mengusulkan teknik compound indexing dan caching layer berbasis Redis untuk mengoptimalkan waktu tanggap query agregasi Indeks Prestasi Kumulatif (IPK) dan jadwal perkuliahan. Hasil eksperimen menunjukkan penurunan latency query rata-rata sebesar 64.2% dari 420ms menjadi 150ms.",
    keywords: ["MongoDB", "Query Optimization", "Compound Index", "Sistem Informasi Akademik", "NoSQL"],
    pdfUrl: "https://scholar.google.com",
    bibtex: `@article{setiawan2024optimasi,
  title={Optimasi Query MongoDB untuk Sistem Informasi Akademik Skala Menengah},
  author={Setiawan, Agus and Hidayat, Rahmat and Nurjanah, Siti},
  journal={Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK)},
  volume={11},
  number={2},
  pages={315--324},
  year={2024},
  publisher={Fakultas Ilmu Komputer Universitas Brawijaya}
}`
  },
  {
    id: "pub-2",
    title: "A Bento-Grid Approach for Academic Portfolio Interfaces: Design System and Usability Assessment",
    authors: ["Agus Setiawan", "Dedi Kurniawan", "Eka Putri"],
    year: 2024,
    journalOrConference: "2024 IEEE International Conference on Information Technology Research (ICITech)",
    publisher: "IEEE Xplore",
    type: "Prosiding",
    indexation: "Scopus",
    doi: "10.1109/ICITech61204.2024.1054321",
    url: "https://ieeexplore.ieee.org",
    citationCount: 8,
    abstract: "Academic portfolio websites often suffer from fragmented information architecture and poor visual hierarchy on mobile devices. This paper presents a Bento-Grid component architecture tailored for academic staff profiles in vocational higher education institutes. Utilizing a modular card matrix layout, the design integrates publications, teaching, and community service metrics into cohesive visual clusters. Usability testing via System Usability Scale (SUS) involving 45 faculty members yielded an average score of 88.5 (Grade A).",
    keywords: ["Bento Grid", "Academic Portfolio", "UI/UX Design", "System Usability Scale", "Vocational Education"],
    pdfUrl: "https://ieeexplore.ieee.org",
    bibtex: `@inproceedings{setiawan2024bento,
  title={A Bento-Grid Approach for Academic Portfolio Interfaces: Design System and Usability Assessment},
  author={Setiawan, Agus and Kurniawan, Dedi and Putri, Eka},
  booktitle={2024 IEEE International Conference on Information Technology Research (ICITech)},
  pages={112--117},
  year={2024},
  organization={IEEE}
}`
  },
  {
    id: "pub-3",
    title: "Machine Learning untuk Prediksi Kelulusan Tepat Waktu Mahasiswa Politeknik Berbasis Random Forest dan Feature Selection",
    authors: ["Agus Setiawan", "Bambang Triatmojo"],
    year: 2023,
    journalOrConference: "Jurnal RESTI (Rekayasa Sistem dan Teknologi Informasi)",
    publisher: "Ikatan Ahli Informatika Indonesia (IAII)",
    type: "Jurnal",
    indexation: "SINTA 3",
    doi: "10.29207/resti.v7i4.4812",
    url: "https://doi.org/10.29207/resti.v7i4.4812",
    citationCount: 22,
    abstract: "Ketepatan waktu kelulusan merupakan indikator kualitatif akreditasi program studi vokasi. Penelitian ini menggunakan data riwayat akademik 1.200 mahasiswa diploma Politeknik Negeri Sriwijaya periode 2018-2022. Algoritma Random Forest dikombinasikan dengan Recursive Feature Elimination (RFE) untuk mengidentifikasi variabel kunci penentu kelulusan. Hasil pengujian menunjukkan akurasi model sebesar 89.4% dengan F1-score 0.88, di mana nilai IPK semester 1-3 dan presensi praktikum menjadi fitur paling berpengaruh.",
    keywords: ["Machine Learning", "Random Forest", "Prediksi Kelulusan", "Politeknik", "RFE"],
    pdfUrl: "https://scholar.google.com",
    bibtex: `@article{setiawan2023machine,
  title={Machine Learning untuk Prediksi Kelulusan Tepat Waktu Mahasiswa Politeknik Berbasis Random Forest dan Feature Selection},
  author={Setiawan, Agus and Triatmojo, Bambang},
  journal={Jurnal RESTI (Rekayasa Sistem dan Teknologi Informasi)},
  volume={7},
  number={4},
  pages={812--819},
  year={2023}
}`
  },
  {
    id: "pub-4",
    title: "Sistem Point of Sale UMKM Berbasis Progressive Web App (PWA) untuk Transaksi Luring dan Daring",
    authors: ["Agus Setiawan", "Fitriani", "Ahmad Fauzi"],
    year: 2023,
    journalOrConference: "Prosiding Seminar Nasional Rekayasa dan Teknologi POLSRI (SNRT)",
    publisher: "Polsri Press",
    type: "Prosiding",
    indexation: "Unindexed",
    doi: "10.32511/snrt.2023.109",
    url: "https://polsri.ac.id",
    citationCount: 6,
    abstract: "Banyak UMKM di Sumatera Selatan mengalami kendala jaringan internet tidak stabil saat mencatat transaksi penjualan secara digital. Solusi yang ditawarkan adalah arsitektur Progressive Web App (PWA) dengan Service Worker dan IndexedDB untuk sinkronisasi offline-first. Saat jaringan terhubung, data otomatis disinkronkan ke server cloud.",
    keywords: ["Progressive Web App", "Point of Sale", "IndexedDB", "Offline First", "UMKM Palembang"],
    pdfUrl: "https://polsri.ac.id",
    bibtex: `@inproceedings{setiawan2023pos,
  title={Sistem Point of Sale UMKM Berbasis Progressive Web App (PWA) untuk Transaksi Luring dan Daring},
  author={Setiawan, Agus and Fitriani and Fauzi, Ahmad},
  booktitle={Prosiding Seminar Nasional Rekayasa dan Teknologi POLSRI (SNRT)},
  pages={45--52},
  year={2023}
}`
  },
  {
    id: "pub-5",
    title: "Data Warehouse Design for Regional MSME Analytics Using Kimball Lifecycle Approach",
    authors: ["Agus Setiawan", "Indah Permatasari", "M. Rizky"],
    year: 2022,
    journalOrConference: "International Journal of Advanced Computer Science and Applications (IJACSA)",
    publisher: "SAI Organization",
    type: "Jurnal",
    indexation: "Scopus",
    doi: "10.14569/IJACSA.2022.0130891",
    url: "https://thesai.org",
    citationCount: 31,
    abstract: "Regional government agencies in South Sumatra encounter difficulties in tracking MSME growth metrics due to siloed relational databases. This paper models an Enterprise Data Warehouse using Kimball Bus Architecture and dimensional modeling (Star Schema). The warehouse aggregates 5 years of historical transaction logs across 12 municipal districts, providing executive analytical dashboards for policy makers.",
    keywords: ["Data Warehouse", "Kimball Architecture", "Star Schema", "Business Intelligence", "MSME Analytics"],
    pdfUrl: "https://thesai.org",
    bibtex: `@article{setiawan2022data,
  title={Data Warehouse Design for Regional MSME Analytics Using Kimball Lifecycle Approach},
  author={Setiawan, Agus and Permatasari, Indah and Rizky, M.},
  journal={International Journal of Advanced Computer Science and Applications (IJACSA)},
  volume={13},
  number={8},
  pages={612--620},
  year={2022}
}`
  },
  {
    id: "pub-6",
    title: "Analisis Sentimen Review Umpan Balik Mahasiswa Terhadap Pembelajaran Daring Menggunakan IndoBERT",
    authors: ["Agus Setiawan", "Tri Handayani"],
    year: 2022,
    journalOrConference: "Jurnal Sistem Informasi (JSI) Universitas Sriwijaya",
    publisher: "Fakultas Ilmu Komputer UNSRI",
    type: "Jurnal",
    indexation: "SINTA 4",
    doi: "10.36706/jsi.v14i2.17291",
    url: "https://ejournal.unsri.ac.id/index.php/jsi",
    citationCount: 19,
    abstract: "Evaluasi kuesioner dosen oleh mahasiswa menghasilkan teks umpan balik acak dalam bahasa Indonesia tidak baku. Penelitian ini menerapkan fine-tuning model IndoBERT (Indonesian BERT) untuk mengklasifikasikan sentimen menjadi positif, netral, dan negatif. Akurasi pengujian mencapai 92.1%, mengungguli Support Vector Machine (SVM) konvensional sebesar 81.3%.",
    keywords: ["Analisis Sentimen", "IndoBERT", "Natural Language Processing", "Evaluasi Pembelajaran", "Deep Learning"],
    pdfUrl: "https://ejournal.unsri.ac.id",
    bibtex: `@article{setiawan2022analisis,
  title={Analisis Sentimen Review Umpan Balik Mahasiswa Terhadap Pembelajaran Daring Menggunakan IndoBERT},
  author={Setiawan, Agus and Handayani, Tri},
  journal={Jurnal Sistem Informasi (JSI) UNSRI},
  volume={14},
  number={2},
  pages={112--121},
  year={2022}
}`
  }
];

export const initialBooksAndHKI: BookHKI[] = [
  {
    id: "book-1",
    type: "Buku Ajar",
    title: "Pemrograman Web Modern dengan React, TypeScript, dan FastAPI",
    year: 2024,
    registrationNumber: "ISBN: 978-623-01-2941-8",
    publisherOrAgency: "Polsri Press (Penerbit Politeknik Negeri Sriwijaya)",
    description: "Buku ajar pegangan mahasiswa Manajemen Informatika dalam merancang aplikasi web skala industri dengan pendekatan Single Page Application (SPA), state management, dan pemodelan REST API.",
    link: "https://polsri.ac.id"
  },
  {
    id: "hki-1",
    type: "Hak Cipta HKI",
    title: "Sistem Informasi Manajemen Tugas Akhir dan Skripsi (SIMTA-MI) POLSRI",
    year: 2023,
    registrationNumber: "No. Hak Cipta: EC00202391823 (Kemenkumham RI)",
    publisherOrAgency: "Direktorat Jenderal Kekayaan Intelektual (DJKI) Kemenkumham RI",
    description: "Program komputer berupa sistem portal manajemen pengajuan judul, alokasi dosen pembimbing, bimbingan berkala, dan verifikasi plagiarism tugas akhir berbasis web.",
    link: "https://e-hakcipta.dgip.go.id"
  },
  {
    id: "hki-2",
    type: "Hak Cipta HKI",
    title: "Aplikasi Kasir Digital POS UMKM Sumsel Mobile Luring-Daring",
    year: 2023,
    registrationNumber: "No. Hak Cipta: EC00202354102 (Kemenkumham RI)",
    publisherOrAgency: "DJKI Kemenkumham RI",
    description: "Perangkat lunak PWA untuk pencatatan kasir dan laporan keuangan mikro UMKM daerah.",
    link: "https://e-hakcipta.dgip.go.id"
  }
];

export const initialPkMProjects: PkMProject[] = [
  {
    id: "pkm-1",
    title: "Pelatihan Digital Marketing & E-Commerce untuk UMKM Palembang",
    year: 2024,
    location: "Kecamatan Ilir Barat I & Pasar 16 Ilir, Palembang",
    targetCommunity: "Pelaku UMKM Kuliner Pempek & Kerajinan Songket Palembang",
    partner: "Dinas Koperasi & UMKM Kota Palembang",
    description: "Program pendampingan komprehensif peningkatan literasi digital bagi pelaku UMKM lokal Palembang. Meliputi pembuatan foto produk profesional, pengelolaan katalog marketplace (Shopee & Tokopedia), optimasi Google Maps Business Profile, serta manajemen transaksi digital QRIS.",
    outcomes: [
      "35 Pelaku UMKM berhasil mendaftarkan Google Business Profile terverifikasi.",
      "Pembuatan toko e-commerce aktif dan materi promosi konten media sosial.",
      "Peningkatan rerata omset mitra hingga 28% dalam waktu 3 bulan paska pelatihan."
    ],
    imageUrl: "https://lh3.googleusercontent.com/aida-public/AB6AXuAd2CKZOsuTlA60wsXNnuaCsW-B6NYtbSN3ylKa0uqcbyq3k2T54z26PJfHQ7P3pU59E6mWn4pwhEuGn47ff355EmaxHIrdvXyhJtmegfJkEJV9qrXm_hvJwkHUmSPjm5m1nESUp3OZTjukz2KES-UH5y_agUCmYXu5EtOuhCPkBerw2u5ootPiP8tRYwDW_Dah24hr8FRrDxWq34bkM9Ig-ycCtizeMlKrw_zOmUuwSFI0Ob91hUfk",
    galleryUrls: [
      "https://lh3.googleusercontent.com/aida-public/AB6AXuAd2CKZOsuTlA60wsXNnuaCsW-B6NYtbSN3ylKa0uqcbyq3k2T54z26PJfHQ7P3pU59E6mWn4pwhEuGn47ff355EmaxHIrdvXyhJtmegfJkEJV9qrXm_hvJwkHUmSPjm5m1nESUp3OZTjukz2KES-UH5y_agUCmYXu5EtOuhCPkBerw2u5ootPiP8tRYwDW_Dah24hr8FRrDxWq34bkM9Ig-ycCtizeMlKrw_zOmUuwSFI0Ob91hUfk",
      "https://lh3.googleusercontent.com/aida-public/AB6AXuAemiY-RWDJihbL_faB-rK9TElTEcW7runUS6OvG8ZSqnhg4qF0GZbU5z0TziIPY1C7uAJ7-6sV2q9pluWn8zJnQzRmGrc1BTKX9MzIsg-I3n0CmlzGCs9j3tyE1juoOmTw0ZgnAK9nzuHfF1ab1_K0AS6eNweFDpB1jFTbNsJ5FIFvlfb-MfG3atBpp9Mn0VM6ydZ3Y4PJmtOPpCbcUsmhwKnWFAjGWdedpyL-OikXPbPrUPq7uFkO"
    ],
    fundingSource: "DIPA PNBP Politeknik Negeri Sriwijaya TA 2024"
  },
  {
    id: "pkm-2",
    title: "Workshop Data Analytics & AI Tools untuk Guru SMK Se-Sumatera Selatan",
    year: 2024,
    location: "Auditorium Jurusan Manajemen Informatika POLSRI, Palembang",
    targetCommunity: "Guru Rekayasa Perangkat Lunak & TKJ SMK Se-Sumsel",
    partner: "Musyawarah Guru Mata Pelajaran (MGMP) Informatika Sumsel",
    description: "Pelatihan peningkatan kapasitas guru kejuruan dalam memanfaatkan tools analisis data modern dan generative AI untuk mendukung pembuatan modul ajar interaktif Kurikulum Merdeka.",
    outcomes: [
      "Pelatihan diikuti oleh 50+ guru dari 25 SMK Negeri dan Swasta.",
      "Penyusunan 12 modul praktikum analisis data tingkat SMK.",
      "Sertifikat kompetensi workshop terakreditasi Polsri."
    ],
    imageUrl: "https://lh3.googleusercontent.com/aida-public/AB6AXuCuWNT3aJlBBBFpOs4ffYE16PfWYsRCZhZun066ygVC1u-SCx7hOI27MqRLcMoxTLgZl3Jg0r5BrFjR1Cl2DbKUe2r47sLnBfY2ZX5-rLK_AyMaf9dM8xPROynLqqdgLJmTF1Y-aHsEynRjgpv4seTZt1s2VRgPQuPz7LcWz3XJi5ops399qTXr3_ObRt0ZT-fIZkFncazeT2JOgznKwPfZUb9JK3_BXZb3Xiot1szP9vmvYpr5Pos1",
    galleryUrls: [
      "https://lh3.googleusercontent.com/aida-public/AB6AXuCuWNT3aJlBBBFpOs4ffYE16PfWYsRCZhZun066ygVC1u-SCx7hOI27MqRLcMoxTLgZl3Jg0r5BrFjR1Cl2DbKUe2r47sLnBfY2ZX5-rLK_AyMaf9dM8xPROynLqqdgLJmTF1Y-aHsEynRjgpv4seTZt1s2VRgPQuPz7LcWz3XJi5ops399qTXr3_ObRt0ZT-fIZkFncazeT2JOgznKwPfZUb9JK3_BXZb3Xiot1szP9vmvYpr5Pos1",
      "https://lh3.googleusercontent.com/aida-public/AB6AXuB6ztBltkUzN723NaqrfuNmjboFAHUClaElD0AqttMDaxav8kHxQwCBgvROEyhBuXT-r77FPGjPasfw5MC3vvfTAvlX5icKG6uK0fRainU5aH9jGlGh6_UOxH4toVOUCXX9OqzxYms6vyeDK0ji-igSz0Y8FEm-rI_V1lgMTuUyaPTBO52nnqiz4rd7tq85S1TJBDrJh5-sHQpJeFxXUX59WcMifYNqwAlkrqFkvY12FQ7SSu1gUHao"
    ],
    fundingSource: "DIPA Hibah Pengabdian Kemendikbudristek 2024"
  },
  {
    id: "pkm-3",
    title: "Implementasi Sistem Kasir Digital POS untuk Warung Kelurahan Bukit Lama",
    year: 2023,
    location: "Kelurahan Bukit Lama, Kec. Ilir Barat I, Palembang",
    targetCommunity: "Pemilik Toko Manisan & Warung Sembako Kelurahan",
    partner: "Kantor Kelurahan Bukit Lama Palembang",
    description: "Hibah perangkat tablet android dan instalasi sistem pencatatan transaksi POS berbasis PWA untuk memudahkan pedagang warung kecil mencatat persediaan stok dan laporan arus kas harian secara otomatis.",
    outcomes: [
      "Implementasi perangkat kasir digital di 15 warung kelurahan.",
      "Modul panduan praktis pengelolaan stok barang dalam bahasa Indonesia.",
      "Reduksi kesalahan pencatatan transaksi manual hingga 90%."
    ],
    imageUrl: "https://lh3.googleusercontent.com/aida-public/AB6AXuC69FR91MUhJdFy30h7XasFQr2pYTexTzCvu1DelUvyrBggq8cChapHpiYjjFMdUr9isTn8g4-XwMaua1nWG1PXTwkGTxlkfyMNG27r4zFgtsvPowe7suexD97SgJzFeZKBtUlRdzM9apvDp9AUbrV4M6cQJj_W2wT7o_hfpFY8S3_O-bsxnp-ZP4DlVNS7gyjKGCxY28hmJw7U2I8p-hEdTFkbXyiNUZCWfD6GfcxZwmegJ559SbcY",
    galleryUrls: [
      "https://lh3.googleusercontent.com/aida-public/AB6AXuC69FR91MUhJdFy30h7XasFQr2pYTexTzCvu1DelUvyrBggq8cChapHpiYjjFMdUr9isTn8g4-XwMaua1nWG1PXTwkGTxlkfyMNG27r4zFgtsvPowe7suexD97SgJzFeZKBtUlRdzM9apvDp9AUbrV4M6cQJj_W2wT7o_hfpFY8S3_O-bsxnp-ZP4DlVNS7gyjKGCxY28hmJw7U2I8p-hEdTFkbXyiNUZCWfD6GfcxZwmegJ559SbcY",
      "https://lh3.googleusercontent.com/aida-public/AB6AXuCs9lnAg9MzkV10EWAmZFVlZg4ZNhsHYUCfH2k53Vt4SKEMLWpCjVY059k8ytfpV2i4fechRCwgahlYjTO5-NdgyVkcgAh5oaulmCMC2wo_-etfnZrzu7yNcB_RlL7hY9HFHOILrnrVWNy7NePVIZ0ZCLWILygSUcTQc0z6CaUF0gmPWHpQmCD3zH8zz2Fxql06NQAT8eBNjgTAv19bZoEETYeEd7x8-r-mSj3XmuRFFkdb4Jci_5la"
    ],
    fundingSource: "DIPA Mandiri Jurusan MI POLSRI TA 2023"
  },
  {
    id: "pkm-4",
    title: "Bimbingan Teknis Website Desa Digital untuk Perangkat Desa Kabupaten Ogan Ilir",
    year: 2023,
    location: "Kecamatan Indralaya Utara, Kabupaten Ogan Ilir, Sumsel",
    targetCommunity: "Aparatur Perangkat Desa & BPD Ogan Ilir",
    partner: "DPMD Kabupaten Ogan Ilir",
    description: "Pembangunan dan Bintek pengelolaan portal informasi desa berbasis OpenSID untuk transparansi alokasi dana desa, layanan administrasi surat-menyurat publik, dan etalase potensi desa.",
    outcomes: [
      "Portal Desa Digital siap pakai terintegrasi domain desa.id.",
      "Pelatihan 20 staf administrasi desa dalam pembaruan konten berita dan pelayanan publik.",
      "Percepatan waktu pelayanan pengurusan surat dari 2 hari menjadi 15 menit."
    ],
    imageUrl: "https://lh3.googleusercontent.com/aida-public/AB6AXuBjC7GKfieKUTaUawU0Spyi7cb-cXTXunumFt7LoiWK30hv4S-JHszEHapU_QiTqjLzz2rAMY1e5t79F7Z2g2ysciU4Ua6bL4gN5owAknyYA4LvrCczDC078LB-OzopBpFIL6C-2ueCzVuOGGf4a3132JCeCmHpk3fZcckc-uHDFwDzT2xiZL7jd7jJIxDWPPjgjKhoZ94ZDTEF6xjnIvF_XZj92zHgzi9GbUN-SpIfAg_uf5tqqWX6",
    galleryUrls: [
      "https://lh3.googleusercontent.com/aida-public/AB6AXuBjC7GKfieKUTaUawU0Spyi7cb-cXTXunumFt7LoiWK30hv4S-JHszEHapU_QiTqjLzz2rAMY1e5t79F7Z2g2ysciU4Ua6bL4gN5owAknyYA4LvrCczDC078LB-OzopBpFIL6C-2ueCzVuOGGf4a3132JCeCmHpk3fZcckc-uHDFwDzT2xiZL7jd7jJIxDWPPjgjKhoZ94ZDTEF6xjnIvF_XZj92zHgzi9GbUN-SpIfAg_uf5tqqWX6"
    ],
    fundingSource: "Program Kemitraan Masyarakat POLSRI 2023"
  }
];

export const initialCertifications: Certification[] = [
  {
    id: "cert-1",
    title: "Sertifikat Pendidik Dosen (Serdos Professional Teacher)",
    issuer: "Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi RI",
    year: 2021,
    certificateNo: "211001088801/SERDOS/2021",
    type: "Pendidik",
    icon: "Award"
  },
  {
    id: "cert-2",
    title: "BNSP Junior Web Developer",
    issuer: "Badan Nasional Sertifikasi Profesi (BNSP) & LSP Komputer",
    year: 2023,
    validUntil: "2026",
    certificateNo: "REG.KOM/621/00192/2023",
    type: "Profesi",
    icon: "BadgeCheck"
  },
  {
    id: "cert-3",
    title: "MikroTik Certified Network Associate (MTCNA)",
    issuer: "MikroTik RouterOS SIA Latvia",
    year: 2022,
    validUntil: "2025",
    type: "Teknis",
    icon: "ShieldCheck"
  },
  {
    id: "cert-4",
    title: "Oracle Database SQL Certified Associate",
    issuer: "Oracle University",
    year: 2020,
    type: "Teknis",
    icon: "Database"
  }
];

export const initialAwards: Award[] = [
  {
    id: "award-1",
    title: "Best Paper Award",
    event: "IEEE International Conference on Information Technology Research (ICITech 2024)",
    issuer: "IEEE Indonesia Section",
    year: 2024,
    category: "Riset Terapan UI/UX & Web Systems"
  },
  {
    id: "award-2",
    title: "Dosen Berprestasi Bidang Tridharma Peringkat II",
    event: "Anugerah Kinerja Dosen Politeknik Negeri Sriwijaya 2023",
    issuer: "Direktur Politeknik Negeri Sriwijaya",
    year: 2023,
    category: "Kinerja Pengajaran & PkM"
  }
];

export const initialOrganizations: Organization[] = [
  {
    id: "org-1",
    role: "Pengurus Bidang Penelitian & Pengabdian",
    organizationName: "APTIKOM (Asosiasi Pendidikan Tinggi Informatika dan Komputer) Wilayah Sumatera Selatan",
    period: "2022 - Sekarang",
    level: "Nasional"
  },
  {
    id: "org-2",
    role: "Member / Anggota Profesional",
    organizationName: "IEEE (Institute of Electrical and Electronics Engineers) Indonesia Section",
    period: "2021 - Sekarang",
    level: "Internasional"
  },
  {
    id: "org-3",
    role: "Sekretaris Tim Penjaminan Mutu Jurusan",
    organizationName: "Jurusan Manajemen Informatika POLSRI",
    period: "2023 - Sekarang",
    level: "Institusi"
  },
  {
    id: "org-4",
    role: "Panitia Pelaksana Wisuda & Penerimaan Mahasiswa Baru",
    organizationName: "Politeknik Negeri Sriwijaya",
    period: "2022 - 2024",
    level: "Institusi"
  }
];

export const initialWorkExperiences: WorkExperience[] = [
  {
    id: "work-1",
    position: "Dosen Tetap (Lektor)",
    company: "Politeknik Negeri Sriwijaya (POLSRI)",
    location: "Palembang, Sumatera Selatan",
    startDate: "2019",
    endDate: "Sekarang",
    isCurrent: true,
    type: "Pendidikan",
    description: "Mengampu mata kuliah pemrograman web, manajemen database, dan data mining untuk program D3 & D4 Manajemen Informatika.",
    achievements: [
      "Penulis modul ajar & kurikulum vokasi berbasis proyek industri",
      "Pembimbing riset terapan mahasiswa di bidang sistem informasi",
      "Aktif pada tridharma: pengajaran, penelitian, dan PkM"
    ],
    icon: "GraduationCap"
  },
  {
    id: "work-2",
    position: "Software Engineer / Web Developer",
    company: "CV. Teknologi Informasi Nusantara",
    location: "Palembang, Sumatera Selatan",
    startDate: "2016",
    endDate: "2019",
    isCurrent: false,
    type: "Profesional",
    description: "Pengembangan sistem informasi dan aplikasi web untuk instansi pemerintahan serta usaha mikro kecil dan menengah (UMKM).",
    achievements: [
      "Merancang & mengembangkan sistem informasi terintegrasi",
      "Optimasi arsitektur basis data untuk performa aplikasi",
      "Mengelola siklus pengembangan dari analisis kebutuhan hingga deployment"
    ],
    icon: "Code"
  },
  {
    id: "work-3",
    position: "IT Consultant / Freelance",
    company: "Proyek Mandiri & Mitra Swasta",
    location: "Sumatera Selatan",
    startDate: "2015",
    endDate: "2019",
    isCurrent: false,
    type: "Profesional",
    description: "Konsultasi dan implementasi teknologi informasi untuk perusahaan, koperasi, dan instansi pendidikan.",
    achievements: [
      "Implementasi sistem penjualan & inventori berbasis web",
      "Pelatihan digitalisasi administrasi bagi pelaku UMKM",
      "Audit & perbaikan infrastruktur jaringan sederhana"
    ],
    icon: "Briefcase"
  }
];

export const initialProjects: Project[] = [
  {
    id: "proj-1",
    title: "Sistem Informasi Akademik Terintegrasi",
    client: "Politeknik Negeri Sriwijaya",
    year: "2024",
    category: "Sistem Informasi",
    status: "Selesai",
    description: "Pengembangan portal akademik untuk pengelolaan data perkuliahan, nilai, dan presensi yang terintegrasi dengan basis data kampus.",
    techStack: ["Laravel", "MySQL", "React", "REST API"],
    link: "https://polsri.ac.id"
  },
  {
    id: "proj-2",
    title: "Aplikasi Point of Sale & Inventori UMKM",
    client: "UMKM Mitra Binaan",
    year: "2023",
    category: "Aplikasi Bisnis",
    status: "Selesai",
    description: "Aplikasi kasir dan manajemen stok untuk pelaku usaha kecil dengan laporan penjualan real-time dan manajemen produk.",
    techStack: ["PHP", "MySQL", "Bootstrap", "Chart.js"],
    link: "https://polsri.ac.id"
  },
  {
    id: "proj-3",
    title: "Sistem Monitoring Data Statistik Daerah",
    client: "Dinas Instansi Pemerintah",
    year: "2022",
    category: "Data & Analitik",
    status: "Selesai",
    description: "Platform visualisasi dan monitoring data statistik dengan fitur dashboard analitik untuk mendukung pengambilan keputusan.",
    techStack: ["React", "Node.js", "MongoDB", "D3.js"],
    link: "https://polsri.ac.id"
  },
  {
    id: "proj-4",
    title: "Digitalisasi Administrasi Koperasi",
    client: "Koperasi Sekunder",
    year: "2021",
    category: "Aplikasi Bisnis",
    status: "Selesai",
    description: "Sistem pengelolaan simpan pinjam dan keanggotaan koperasi berbasis web dengan laporan keuangan otomatis.",
    techStack: ["Laravel", "MySQL", "Tailwind CSS"],
    link: "https://polsri.ac.id"
  }
];
