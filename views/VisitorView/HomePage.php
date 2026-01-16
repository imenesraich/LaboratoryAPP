<?php
require_once __DIR__ . '/../layouts/UserLayout.php';

class HomeView extends BaseView
{
    private $projects;
    private $publications;
    private $events;
    private $labInfo;

    public function __construct($projects, $publications, $events, $labInfo)
    {
        $this->projects = $projects;
        $this->publications = $publications;
        $this->events = $events;
        $this->labInfo = $labInfo;
    }

    private function getLink($type, $id) {
        return match($type) {
            'publication' => "index.php?action=viewPublicationPublic&id=$id",
            'project' => "index.php?action=viewProjectPublic&id=$id",
            'event' => "index.php?action=viewEventPublic&id=$id",
            default => '#',
        };
    }

    public function render()
    {
        ?>
        
        <?php if (!empty($this->projects) || !empty($this->publications) || !empty($this->events)): ?>
            <div id="homepageCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    $slides = array_merge(
                        array_map(fn($p) => [
                            'type' => 'project',
                            'id' => $p['id'],
                            'title' => $p['title'],
                            'desc' => $p['description'],
                            'image' => $p['image_path'] ?? 'assets/images/org.png'
                        ], $this->projects),
                        array_map(fn($pub) => [
                            'type' => 'publication',
                            'id' => $pub['id'],
                            'title' => $pub['title'],
                            'desc' => $pub['abstract'],
                            'image' => $pub['image_path'] ?? 'assets/images/Genetic-mapping.jpg'
                        ], $this->publications),
                        array_map(fn($e) => [
                            'type' => 'event',
                            'id' => $e['id'],
                            'title' => $e['title'],
                            'desc' => $e['description'] ?? '',
                            'image' => $e['image_path'] ?? 'assets/images/hq720.jpg',
                            'event_date' => $e['event_date'] ?? null
                        ], $this->events)
                    );

                    foreach ($slides as $index => $slide): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="<?= $slide['image'] ?>" class="d-block w-100" alt="<?= htmlspecialchars($slide['title']) ?>">
                            <div class="carousel-caption d-none d-md-block">
                                <h5><?= htmlspecialchars($slide['title']) ?></h5>
                                <p><?= htmlspecialchars($slide['desc']) ?></p>
                                <a href="<?= $this->getLink($slide['type'], $slide['id']) ?>" class="btn btn-primary">Voir plus</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#homepageCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#homepageCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        <?php endif; ?>

       
        <main class="home-content">

          
            <section class="news">
                <h2>Actualités scientifiques</h2>
                <?php if (!empty($this->projects) || !empty($this->publications)): ?>
                    <div class="cards">
                        <?php foreach ($this->projects as $p): ?>
                            <div class="card">
                                <h3><?= htmlspecialchars($p['title']) ?></h3>
                                <p><?= htmlspecialchars($p['description']) ?></p>
                                <a href="<?= $this->getLink('project', $p['id']) ?>" class="btn btn-sm btn-primary">Voir plus</a>
                            </div>
                        <?php endforeach; ?>

                        <?php foreach ($this->publications as $pub): ?>
                            <div class="card">
                                <h3><?= htmlspecialchars($pub['title']) ?></h3>
                                <p><?= htmlspecialchars($pub['abstract']) ?></p>
                                <a href="<?= $this->getLink('publication', $pub['id']) ?>" class="btn btn-sm btn-primary">Voir plus</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Aucune actualité scientifique pour le moment.</p>
                <?php endif; ?>
            </section>

            
            <section class="lab-info">
                <h2>À propos du laboratoire</h2>
                <p><?= htmlspecialchars($this->labInfo['description']) ?></p>
                <p><strong>Thèmes de recherche:</strong> <?= htmlspecialchars($this->labInfo['research_themes']) ?></p>
                <img src="<?= $this->labInfo['organigram_image'] ?? 'assets/images/org.png' ?>" alt="Organigramme">
            </section>

          
            <section class="events">
                <h2>Événements à venir</h2>
                <?php if (!empty($this->events)): ?>
                    <div class="event-cards">
                        <?php foreach ($this->events as $e): ?>
                            <div class="card">
                                <h3><?= htmlspecialchars($e['title']) ?></h3>
                                <p><?= isset($e['event_date']) ? date('d/m/Y', strtotime($e['event_date'])) : 'Date non définie' ?></p>
                                <p><?= htmlspecialchars($e['description'] ?? '') ?></p>
                                <a href="<?= $this->getLink('event', $e['id']) ?>" class="btn btn-sm btn-primary">Voir plus</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Aucun événement à venir pour le moment.</p>
                <?php endif; ?>
            </section>

        </main>
        <?php
    }
}
