<?php

declare(strict_types=1);

namespace GlobyApp\ZettleApi\Tests\Unit\Client\Image;

use GlobyApp\ZettleApi\Client\Image\Exceptions\FileIsNotAnImageException;
use GlobyApp\ZettleApi\Client\Image\Exceptions\ImageIsToSmallException;
use GlobyApp\ZettleApi\Client\Image\Exceptions\ImageTypeNotAllowedException;
use GlobyApp\ZettleApi\Client\Image\Exceptions\MaximumImageFileSizeExcededException;
use GlobyApp\ZettleApi\Client\Image\ImageFileUpload;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\Small]
final class ImageFileUploadTest extends TestCase
{
    /**
     */
    #[\PHPUnit\Framework\Attributes\Test]
    public function productImageUpload_withImage(): void
    {
        $file = __DIR__ . '/files/50x50-good.png';
        $imageFormat = 'PNG';
        $imageData = iconv('UTF-8', 'UTF-8//IGNORE', utf8_encode(file_get_contents($file)));
        $productImageUpload = new ImageFileUpload($file);

        $this->assertInstanceOf(ImageFileUpload::class, $productImageUpload);
        $this->assertSame(['imageFormat' => $imageFormat, 'imageData' => $imageData], json_decode($productImageUpload->getPostBodyData(), true));
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function fileSizeIsToBig_shouldThrowException(): void
    {
        $this->expectException(MaximumImageFileSizeExcededException::class);

        new ImageFileUpload(__DIR__ . '/files/3840x2160-filesize-to-big.png');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function fileIsNotAnImage_shouldThrowException(): void
    {
        $this->expectException(FileIsNotAnImageException::class);

        new ImageFileUpload(__DIR__ . '/files/text.txt');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function notAllowedFileType_shouldThrowException(): void
    {
        $this->expectException(ImageTypeNotAllowedException::class);

        new ImageFileUpload(__DIR__ . '/files/50x50-file-type-not-allowed.swf');
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function toSmallImageSize_shouldThrowException(): void
    {
        $this->expectException(ImageIsToSmallException::class);

        new ImageFileUpload(__DIR__ . '/files/1x1-to-small.png');
    }
}
