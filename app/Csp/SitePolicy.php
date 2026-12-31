<?php

namespace App\Csp;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;

class SitePolicy implements Preset
{
    public function configure(Policy $policy): void
    {
        $policy
            ->add(Directive::BASE, Keyword::SELF)
            ->add(Directive::CONNECT, Keyword::SELF)
            ->add(Directive::DEFAULT, Keyword::SELF)
            ->add(Directive::FORM_ACTION, Keyword::SELF)
            ->add(Directive::IMG, [
                Keyword::SELF,
                'data:',
                'https://via.placeholder.com',
                'https://images.unsplash.com',
                'https://cdnjs.cloudflare.com',
                'https:',
            ])
            ->add(Directive::SCRIPT, [
                Keyword::SELF,
                Keyword::UNSAFE_INLINE,
                'https://cdnjs.cloudflare.com',
                'https://cdn.jsdelivr.net',
            ])
            ->add(Directive::STYLE, [
                Keyword::SELF,
                Keyword::UNSAFE_INLINE,
                'https://cdnjs.cloudflare.com',
                'https://fonts.googleapis.com',
            ])
            ->add(Directive::FONT, [
                Keyword::SELF,
                'https://cdnjs.cloudflare.com',
                'https://fonts.gstatic.com',
                'data:',
            ])
            ->add(Directive::FRAME, [
                Keyword::SELF,
                'https://www.youtube.com',
                'https://youtube.com',
                'https://www.youtube-nocookie.com',
                'https://player.vimeo.com',
            ])
            ->add(Directive::MEDIA, [
                Keyword::SELF,
                'https:',
            ])
            ->add(Directive::OBJECT, Keyword::NONE)
            ->addNonce(Directive::SCRIPT)
            ->addNonce(Directive::STYLE);
    }
}
