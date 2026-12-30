<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Api;

use GlobyApp\ZettleApi\API\Image;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class ImageTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function image(): void
    {
        $filename = 'image.jpg';

        $image = new Image($filename);

        $this->assertSame(Image::BASE_URL . 'o/' . $filename, $image->getLargeImageUrl());
        $this->assertSame(Image::BASE_URL . 'L/' . $filename, $image->getSmallImageUrl());
    }
}
