<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\TeamController;
use App\Repository\TeamRepository;
use App\Service\TeamService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالفرق extends TestCase
{
    private $teamController;
    private $teamRepository;
    private $teamService;

    protected function setUp(): void
    {
        $this->teamRepository = $this->createMock(TeamRepository::class);
        $this->teamService = $this->createMock(TeamService::class);
        $this->teamController = new TeamController($this->teamRepository, $this->teamService);
    }

    public function testGetAllTeams()
    {
        $expectedResponse = ['teams' => []];
        $this->teamRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse);
        $response = $this->teamController->getAllTeams();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetTeamById()
    {
        $expectedResponse = ['team' => []];
        $this->teamRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse);
        $response = $this->teamController->getTeamById(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateTeam()
    {
        $expectedResponse = ['message' => 'Team created successfully'];
        $this->teamService->expects($this->once())
            ->method('createTeam')
            ->with(['name' => 'Team Name'])
            ->willReturn($expectedResponse);
        $request = new Request([], [], ['name' => 'Team Name']);
        $response = $this->teamController->createTeam($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateTeam()
    {
        $expectedResponse = ['message' => 'Team updated successfully'];
        $this->teamService->expects($this->once())
            ->method('updateTeam')
            ->with(1, ['name' => 'Team Name'])
            ->willReturn($expectedResponse);
        $request = new Request([], [], ['name' => 'Team Name']);
        $response = $this->teamController->updateTeam(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteTeam()
    {
        $expectedResponse = ['message' => 'Team deleted successfully'];
        $this->teamRepository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn($expectedResponse);
        $response = $this->teamController->deleteTeam(1);
        $this->assertEquals($expectedResponse, $response);
    }
}