<?php
require_once 'config.php';
require_once 'auth.php';

$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$results = [];

if (!empty($query)) {
    
    $pages = ['about', 'trainers', 'services', 'membership', 'contact', 'blog', 'timetable'];
    
    foreach ($pages as $page) {
        $content = file_get_contents($page . '.php');
        if (stripos($content, $query) !== false) {
            $results[] = [
                'title' => ucfirst($page),
                'link' => $page . '.php',
                'description' => 'Found in ' . ucfirst($page) . ' page'
            ];
        }
    }
    
   
}

$pageTitle = "Search Results - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>

<section class="search-results">
    <div class="container">
        <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
        
        <?php if (empty($query)): ?>
            <p>Please enter a search term.</p>
        <?php elseif (empty($results)): ?>
            <p>No results found for "<?php echo htmlspecialchars($query); ?>".</p>
        <?php else: ?>
            <div class="results-list">
                <?php foreach ($results as $result): ?>
                    <div class="result-item">
                        <h3><a href="<?php echo $result['link']; ?>"><?php echo $result['title']; ?></a></h3>
                        <p><?php echo $result['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.search-results {
    margin-top: 80px;
    padding: 50px 20px;
    background: #0a192f;
    color: white;
    min-height: calc(100vh - 80px);
}

.search-results .container {
    max-width: 800px;
    margin: 0 auto;
}

.search-results h2 {
    color: #d4af37;
    margin-bottom: 30px;
    position: relative;
}

.search-results h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background: #d4af37;
    margin: 15px 0;
    border-radius: 2px;
}

.results-list {
    margin-top: 30px;
}

.result-item {
    background: #172a45;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 5px;
    border: 1px solid #d4af37;
}

.result-item h3 a {
    color: #d4af37;
    text-decoration: none;
    transition: color 0.3s;
}

.result-item h3 a:hover {
    color: #ffd700;
}

.result-item p {
    color: #cccccc;
    margin-top: 10px;
}
</style>

<?php require_once 'footer.php'; ?>