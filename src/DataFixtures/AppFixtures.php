<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
    ) {}

    private function slugify(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', trim($text));
        return $text;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        // Admin user
        $admin = new User();
        $admin->setEmail('admin@blog.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'password'));
        $manager->persist($admin);

        // Categories
        $categories = [];
        foreach (['PHP', 'Symfony', 'Docker', 'JavaScript'] as $name) {
            $cat = new Category();
            $cat->setName($name);
            $cat->setSlug($this->slugify($name));
            $manager->persist($cat);
            $categories[] = $cat;
        }

        // Posts
        for ($i = 0; $i < 20; $i++) {
            $post = new Post();
            $title = $faker->sentence(6);
            $post->setTitle($title);
            $post->setSlug($this->slugify($title) . '-' . $i);
            $post->setContent($faker->paragraphs(4, true));
            $post->setPublished($faker->boolean(80));
            $post->setAuthor($admin);
            $post->setCategory($faker->randomElement($categories));
            $post->setCreatedAt(new \DateTimeImmutable($faker->dateTimeBetween('-1 year')->format('Y-m-d H:i:s')));
            $manager->persist($post);
        }

        $manager->flush();
    }
}
