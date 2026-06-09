<?php
namespace Ratchet\Server;
use Ratchet\ConnectionInterface;
use Ratchet\Traits\DynamicPropertiesTrait;
use React\Socket\ConnectionInterface as SocketConnection;

/**
 * {@inheritdoc}
 */
class IoConnection implements ConnectionInterface {
    use DynamicPropertiesTrait;

    /**
     * @var \React\Socket\ConnectionInterface
     */
    protected $conn;

    /**
     * @var int
     */
    public $resourceId = 0;

    /**
     * @var string
     */
    public $remoteAddress = '';


    /**
     * @param \React\Socket\ConnectionInterface $conn
     */
    public function __construct(SocketConnection $conn) {
        $this->conn = $conn;
    }

    /**
     * {@inheritdoc}
     */
    public function send($data) {
        $this->conn->write($data);

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function close() {
        $this->conn->end();
    }
}
