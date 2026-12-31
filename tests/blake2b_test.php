<?php
// Checks Blake2b.php against known answers.
require __DIR__ . '/../includes/Blake2b.php';

use blake\Blake2b;

// [input length, BLAKE2b-256, BLAKE2b-512], generated with Python's hashlib.
// Lengths sit on and around the 128-byte block boundaries.
$vectors = [
    [0, '0e5751c026e543b2e8ab2eb06099daa1d1e5df47778f7787faab45cdf12fe3a8', '786a02f742015903c6c6fd852552d272912f4740e15847618a86e217f71f5419d25e1031afee585313896444934eb04b903a685b1448b755d56f701afe9be2ce'],
    [1, '03170a2e7597b7b7e3d84c05391d139a62b157e78786d8c082f29dcf4c111314', '2fa3f686df876995167e7c2e5d74c4c7b6e48f8068fe0e44208344d480f7904c36963e44115fe3eb2a3ac8694c28bcb4f5a0f3276f2e79487d8219057a506e4b'],
    [3, '3d8c3d594928271f44aad7a04b177154806867bcf918e1549c0bc16f9da2b09b', '40a374727302d9a4769c17b5f409ff32f58aa24ff122d7603e4fda1509e919d4107a52c57570a6d94e50967aea573b11f86f473f537565c66f7039830a85d186'],
    [127, 'f2fe67ff342e21b8f45e8f2e0bcd1d9243245d50ee6c78042e9c491388791c72', 'b6292669ccd38d5f01caae96ba272c76a879a45743afa0725d83b9ebb26665b731f1848c52f11972b6644f554c064fa90780dbbbf3a89d4fc31f67df3e5857ef'],
    [128, 'c3582f71ebb2be66fa5dd750f80baae97554f3b015663c8be377cfcb2488c1d1', '2319e3789c47e2daa5fe807f61bec2a1a6537fa03f19ff32e87eecbfd64b7e0e8ccff439ac333b040f19b0c4ddd11a61e24ac1fe0f10a039806c5dcc0da3d115'],
    [129, 'f7f3c46ba2564ff4c4c162da1f5b605f9f1c4aa6a20652a9f9a337c1a2f5b9c9', 'f59711d44a031d5f97a9413c065d1e614c417ede998590325f49bad2fd444d3e4418be19aec4e11449ac1a57207898bc57d76a1bcf3566292c20c683a5c4648f'],
    [255, 'd9ef0fc521b4266d16df662bec231bc2ec3989e7adeaf63169c295dc239dbbea', 'fe2c02da499516b0e9fb2dd70c49eb3629039f632e20a880946fb7bc97a7ab09deb7d48774d7f0648141c9d9ede19ae6e0dbf07863a128cf4b00195f0f179f74'],
    [256, '582f782226018ec33076bd8d1c42413530ac7e1126260ffc0f306ba3befc3f24', '93463ac058b6163eb43be3f5bb32b28541498f4e3366f1effe253ad44e1e076e41c3616046027c82a7124f8f4746668ad10b12e8e25a95ac8f3151df01cd5a93'],
    [257, '227e15ed64ee8e93eb7bc53828f76eed974f2c4ab1408c3d08f212b7f8d69904', '9ca40e2ddee9436dbbd08efc65dbaf4870059f5eb3d76efd20241ae5bf13c60f250b882ea5c564838257a3fc95c496819ace2c6490b55b268535208dfc31822c'],
    [384, '84207d1b15b6e7de429800169ff777c1ea01207c3669918f69668a55104c883c', '341ed9e809e36bd2017e29c12c46fd0bc0684e7f0f4cdcde4da7bc8de96248a8aa4f2086392d29ef8ccf3bc17ded4eff49be2524f9e275d4481f18e211dee384'],
    [385, '8083b52fabe1946f13fe3c5d5540c746fe6bb78aa675dbcaf6557dff00eadf79', '83b28603193249c295cc95d20091b885fe0c282c27055ee342ecdbc3687dae32f32023dc04adc9cb73c14036b2101ac5c38a5795cf91bb57d422c991d14cbad0'],
    [1000, 'b372d0608f720c8c3dd41e9c8eecb10143b41abe520b616607e754bf79c08331', 'c11e1c0340bd7e5a1b275f1230c962fad215ecb1391486e74e31b960a2f2996381a5fad092da06841d5f26e38f6ecfeaf441acbcd1c2de61aef121e7927175f5'],
];

$failed = 0;
function check($label, $actual, $expected)
{
    global $failed;
    $ok = $actual === $expected;
    $failed += $ok ? 0 : 1;
    echo ($ok ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
}

foreach ($vectors as [$n, $h256, $h512]) {
    $data = '';
    for ($i = 0; $i < $n; $i++) {
        $data .= chr($i % 251);
    }
    check("BLAKE2b-256, $n bytes", bin2hex((new Blake2b())->hash($data)), $h256);
    check("BLAKE2b-512, $n bytes", bin2hex((new Blake2b(64))->hash($data)), $h512);
}

// Stored values visible in the original project's database screenshot.
check('stored value for 123456', md5((new Blake2b())->hash('123456')), '65045b6bec753823053e8e754ce317d0');
check('stored value for qwerty', md5((new Blake2b())->hash('qwerty')), '56c993492a5d89a99d4dbd4522acec04');

exit($failed ? 1 : 0);
