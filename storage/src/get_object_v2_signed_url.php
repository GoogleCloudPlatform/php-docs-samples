<?php
/**
 * Copyright 2019 Google LLC
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

/**
 * For instructions on how to run the full sample:
 *
 * @see https://github.com/GoogleCloudPlatform/php-docs-samples/tree/main/storage/README.md
 */

namespace Google\Cloud\Samples\Storage;

# [START storage_generate_signed_url]
use Google\Cloud\Storage\StorageClient;

/**
 * Generate a v2 signed URL for downloading an object.
 *
 * Warning: The legacy V2 signing process isn't considered secure and lacks the
 * security protections of V4 signing. For stronger security, use the V4 signing
 * process (https://cloud.google.com/storage/docs/access-control/signed-urls)
 * instead and migrate any existing V2 signed URL workflows to V4.
 *
 * @param string $bucketName The name of your Cloud Storage bucket.
 *        (e.g. 'my-bucket')
 * @param string $objectName The name of your Cloud Storage object.
 *        (e.g. 'my-object')
 */
function get_object_v2_signed_url(string $bucketName, string $objectName): void
{
    $storage = new StorageClient();
    $bucket = $storage->bucket($bucketName);
    $object = $bucket->object($objectName);
    # This URL is valid for 1 hour
    $url = $object->signedUrl(
        new \DateTime('next hour'),
        [
            'version' => 'v2',
        ]
    );

    printf('The signed url for %s is %s\n', $objectName, $url);
}
# [END storage_generate_signed_url]

// The following 2 lines are only needed to run the samples
require_once __DIR__ . '/../../testing/sample_helpers.php';
\Google\Cloud\Samples\execute_sample(__FILE__, __NAMESPACE__, $argv);
