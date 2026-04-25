<?php
require_once '../config.php';
$page_title = 'Problems We Address';
include '../header.php';
include '../navbar.php';
?>

<main class="page-content">
    <div class="container">
        <h1>Challenges in Rural Connectivity</h1>
        
        <div class="problems-grid">
            <div class="problem-card">
                <h3>🚫 No All-Weather Roads</h3>
                <p>Many villages remain inaccessible during monsoons, isolating communities for months.</p>
                <div class="impact">Impact: 40% of rural villages</div>
            </div>
            
            <div class="problem-card">
                <h3>🏥 Limited Healthcare Access</h3>
                <p>Poor roads delay emergency medical care, leading to preventable deaths.</p>
                <div class="impact">Impact: 30% increase in mortality</div>
            </div>
            
            <div class="problem-card">
                <h3>📚 Education Barriers</h3>
                <p>Children walk miles on unsafe paths, resulting in high dropout rates.</p>
                <div class="impact">Impact: 25% dropout rate</div>
            </div>
            
            <div class="problem-card">
                <h3>💰 Economic Stagnation</h3>
                <p>Farmers can't transport produce, leading to waste and poverty.</p>
                <div class="impact">Impact: 60% income loss potential</div>
            </div>
            
            <div class="problem-card">
                <h3>📡 Digital Divide</h3>
                <p>No road connectivity means no internet or mobile network access.</p>
                <div class="impact">Impact: 80% no digital access</div>
            </div>
            
            <div class="problem-card">
                <h3>🚨 Emergency Response</h3>
                <p>Fire, police, and disaster relief cannot reach remote villages quickly.</p>
                <div class="impact">Impact: 4-6 hours response time</div>
            </div>
        </div>
        
        <div class="real-stories">
            <h2>Real Stories, Real Impact</h2>
            <div class="story">
                <p>"During last year's floods, our village was cut off for 2 weeks. A pregnant woman couldn't reach the hospital in time."</p>
                <cite>- Village Elder, Uttarakhand</cite>
            </div>
            <div class="story">
                <p>"My children have to cross a river to reach school. During rains, they can't attend for months."</p>
                <cite>- Mother of three, Bihar</cite>
            </div>
        </div>
    </div>
</main>

<?php include '../footer.php'; ?>