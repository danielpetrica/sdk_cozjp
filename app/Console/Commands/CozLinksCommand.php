<?php

namespace App\Console\Commands;

use App\Services\Coz\Contracts\CozClientInterface;
use App\Services\Coz\DTO\LinkCreateData;
use App\Services\Coz\DTO\LinkUpdateData;
use Illuminate\Console\Command;

class CozLinksCommand extends Command
{
    protected $signature = 'coz:links
        {--list : List links}
        {--create= : Create a link with the given URL}
        {--get= : Get a link by ID}
        {--update= : Update a link by ID}
        {--url= : New URL for update}
        {--delete= : Delete a link by ID}
    ';

    protected $description = 'Lightweight local command to exercise Coz.jp API integration';

    protected bool $hidden = true; // keep it low profile

    public function handle(CozClientInterface $client): int
    {
        try {
            if ($this->option('list')) {
                $result = $client->listLinks();
                foreach ($result as $link) {
                    $this->line($link->id.' | '.$link->short_url.' -> '.$link->url);
                }
                return \Symfony\Component\Console\Command\Command::SUCCESS;
            }

            if ($url = $this->option('create')) {
                $data = new LinkCreateData(url: $url);
                $link = $client->createLink($data);
                $this->info('Created: '.$link->id.' '.$link->short_url);
                return \Symfony\Component\Console\Command\Command::SUCCESS;
            }

            if ($id = $this->option('get')) {
                $link = $client->getLink($id);
                $this->info('Link: '.$link->id.' '.$link->short_url.' -> '.$link->url);
                return \Symfony\Component\Console\Command\Command::SUCCESS;
            }

            if ($id = $this->option('update')) {
                $newUrl = (string) $this->option('url');
                if (!$newUrl) {
                    $this->error('--url is required when using --update');
                    return \Symfony\Component\Console\Command\Command::INVALID;
                }
                $data = new LinkUpdateData(url: $newUrl);
                $link = $client->updateLink($id, $data);
                $this->info('Updated: '.$link->id.' '.$link->short_url.' -> '.$link->url);
                return \Symfony\Component\Console\Command\Command::SUCCESS;
            }

            if ($id = $this->option('delete')) {
                $ok = $client->deleteLink($id);
                $this->info($ok ? 'Deleted' : 'Not deleted');
                return $ok ? \Symfony\Component\Console\Command\Command::SUCCESS : \Symfony\Component\Console\Command\Command::FAILURE;
            }

            $this->line('No action. Use --list, --create=URL, --get=ID, --update=ID --url=URL, or --delete=ID');
            return \Symfony\Component\Console\Command\Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return \Symfony\Component\Console\Command\Command::FAILURE;
        }
    }
}
