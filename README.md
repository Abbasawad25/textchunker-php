# textchunker-php
A simple tool through which you can divide the submitted text into parts according to your request
# TextChunker

A lightweight PHP tool that splits long text into smaller parts, giving you full control over how and where to display each section.

## Features

**1. Flexible Splitting**
Split your text by number of parts or by characters/words per chunk. The function handles the rest automatically.

**2. Full Display Control**
Since each part is returned as a separate array element, you can:
- Show only one part per page for pagination
- Insert ads, HTML, or custom content between parts
- Reorder parts however you want - show the last part first if needed

**3. Simple Usage**
One function that takes your text and chunk size, and returns a ready-to-use array.

**4. UTF-8 Safe**
Uses `mb_*` functions to properly handle Arabic, English, and any multibyte text without breaking characters.

## Installation

Include the file in your project:
how to useg

```php
require 'function.php';
$content = "text .....";// content or subject
$num_parts = 5; number parts
// subject to parts 
$parts = split_article($content, $num_parts);
// view data sparts
echo $parts[0] // parts one
added ads
//ads
echo $parts[4]
//ads
echo $parts[1]
// added ads or imagr
echo $parts[2]
// ads
echo $parts[3]
//added ads
echo $parts[4]
