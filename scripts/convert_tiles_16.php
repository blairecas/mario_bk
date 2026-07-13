<?php

    $img = imagecreatefrompng(pathinfo(__FILE__, PATHINFO_DIRNAME).'/../graphics/Tiles.png');
    $width = imagesx($img);
    $height = imagesy($img);
    echo "Image: $width x $height\n";
    $tiles_dx = intval($width / 16);
    $tiles_dy = intval($height / 16);
    echo "Tiles: $tiles_dx x $tiles_dy\n";
    
    // tiles array
    $tilesArray = Array();
    
    // scan image and create map and array
    for ($tiley=0; $tiley<$tiles_dy; $tiley++)
    {
        for ($tilex=0; $tilex<$tiles_dx; $tilex++)
        {
            // create a tile
	    $tile = Array();
	    for ($y=0; $y<16; $y++)
            {
		for ($i=0; $i<2; $i++)
		{
                    $res = 0; 
		    for ($x=0; $x<8; $x++)
		    {
		        $py = $tiley*16 + $y;
		        $px = $tilex*16 + $i*8 + $x;
		        $res = ($res >> 2) & 0xFFFF;
		        $rgb_index = imagecolorat($img, $px, $py);
		        $rgba = imagecolorsforindex($img, $rgb_index);
		        $r = $rgba['red'];
		        $g = $rgba['green'];
		        $b = $rgba['blue'];
		        if ($r > 127) $res = $res | 0b1100000000000000;
		        if ($g > 127) $res = $res | 0b1000000000000000;
		        if ($b > 127) $res = $res | 0b0100000000000000;
		    }
		    array_push($tile, $res);
		}
            }
            array_push($tilesArray, $tile);
        }
    }
    
    echo "Total tiles: ".count($tilesArray)."\n";
    
    ////////////////////////////////////////////////////////////////////////////
    
    echo "Writing tiles ...\n";
    $f = fopen(pathinfo(__FILE__, PATHINFO_DIRNAME)."/../tiles.mac", "w");

    for ($t=0; $t<count($tilesArray); $t++)
    {
	$tile = $tilesArray[$t];
	fputs($f, "TileData".str_pad("".$t, 3, "0", STR_PAD_LEFT).":\n");
	fputs($f, "\t.word\t");
	for ($i=0; $i<32; $i++)
	{
	    fputs($f, decoct($tile[$i]));
	    if ($i<31) fputs($f, ", "); else fputs($f, "\n");
	}
    }
    fputs($f, "\n\n");

    fclose($f);
    
?>